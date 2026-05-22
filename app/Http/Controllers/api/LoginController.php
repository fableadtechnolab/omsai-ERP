<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\FaceLoginAudit;
use App\Models\User;
use App\Models\CustomInvoice;
use App\Models\LogAttendance;
use App\Models\Attendance;
use App\Models\Setting;
use App\Services\FaceRecognitionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use App\Models\{PurchaseInvoice, Order, Expense, Notification, Product};

class LoginController extends Controller
{

    public function login(Request $request)
    {
        $request->validate([
            'email'     => 'required|string|email',
            'password'  => 'required|string',
            'latitude'  => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $key   = 'login-attempts-' . $request->ip();
        $force = filter_var($request->input('force', false), FILTER_VALIDATE_BOOLEAN);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'status' => false,
                'error'  => 'Too many login attempts. Please try again after 10 minutes.',
            ], 429);
        }

        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            RateLimiter::hit($key, 600);
            return response()->json(['status' => false, 'error' => 'Login Credential Wrong'], 401);
        }

        RateLimiter::clear($key);
        $user = Auth::user();

        if ((int) $user->isDeleted === 1) {
            Auth::logout();
            return response()->json([
                'status' => false,
                'error'  => 'Your account is inactive, Please contact admin',
            ], 403);
        }

        // 🔹 Location validation for staff password login
        if ($user->role === 'staff') {
            $latitude  = $request->input('latitude');
            $longitude = $request->input('longitude');

            if ($latitude === null || $longitude === null) {
                Auth::logout();
                return response()->json([
                    'status'            => false,
                    'error'             => 'Location access is required for staff login. Please allow location permission and try again.',
                    'require_location'  => true,
                ], 403);
            }

            $locationError = $this->validateFaceLoginLocation($user, (float) $latitude, (float) $longitude);
            if ($locationError) {
                Auth::logout();
                return response()->json([
                    'status' => false,
                    'error'  => $locationError,
                ], 403);
            }
        }

        $token = $user->createToken('LaravelPassportToken')->accessToken;

        // Get permissions
        $permissions          = $user->permissions()->with('module')->get();
        $formattedPermissions = [];
        foreach ($permissions as $permission) {
            $moduleName = $permission->module->module ?? 'Unknown';
            $formattedPermissions[$moduleName] = [
                'id'         => $permission->id,
                'user_id'    => $permission->user_id,
                'module_id'  => $permission->module_id,
                'view'       => $permission->view,
                'create'     => $permission->add,
                'update'     => $permission->edit,
                'delete'     => $permission->delete,
                'created_at' => $permission->created_at,
            ];
        }

        $redirect = route('auth.dashboard');
        $this->createLoginNotification($user);

        if ($user->role === 'staff') {
            $now         = now('Asia/Kolkata');
            $today       = $now->format('Y-m-d');
            $currentTime = $now->format('H:i:s');

            // 🔹 Determine initial status based on login time
            //    >= 14:00 → Half Day immediately
            //    <= grace  → Full Present
            //    between   → Present (recalculated at checkout)
            $settings  = Setting::where('branch_id', $user->branch_id)->first();
            $graceTime = $settings->grace_period ?? '09:45:00';

            if (\Carbon\Carbon::parse($currentTime)->gte(\Carbon\Carbon::parse('14:00:00'))) {
                $initStatus = 'H';
            } else {
                $initStatus = 'P';
            }

            // 🔹 Check for an ACTIVE session
            $activeSession = LogAttendance::where('user_id', $user->id)
                ->where('check_date', $today)
                ->whereNull('checkout_out')
                ->first();

            if ($activeSession && !$force) {
                return response()->json([
                    'status'           => true,
                    'warning'          => true,
                    'message'          => 'You are already checked in today. Do you want to log in again and start a new session?',
                    'user'             => $user,
                    'token'            => $token,
                    'redirect'         => route('auth.profile'),
                    'permissions'      => $formattedPermissions,
                    'showAppointments' => false,
                ]);
            }

            // 🔹 Create new LogAttendance session row
            LogAttendance::create([
                'user_id'      => $user->id,
                'check_date'   => $today,
                'check_in'     => $currentTime,
                'checkout_out' => null,
                'branch_id'    => $user->branch_id ?? '0',
            ]);

            // 🔹 Update the daily Attendance summary row
            $attendance = Attendance::where('user_id', $user->id)->where('date', $today)->first();

            if (!$attendance) {
                Attendance::create([
                    'user_id'        => $user->id,
                    'branch_id'      => $user->branch_id ?? '0',
                    'date'           => $today,
                    'check_in_time'  => $currentTime,
                    'check_out_time' => null,
                    'status'         => $initStatus,
                ]);
            } else {
                // Re-login: open the day again, update status if it got worse
                $attendance->update([
                    'check_out_time' => null,
                    'status'         => $initStatus,
                ]);
            }

            $redirect = route('auth.profile');
        }

        return response()->json([
            'status'           => true,
            'token'            => $token,
            'user'             => $user,
            'redirect'         => $redirect,
            'permissions'      => $formattedPermissions,
            'showAppointments' => ($user->role !== 'staff'),
        ]);
    }

    public function faceLogin(Request $request)
    {
        $request->validate([
            'face_descriptor' => 'required|array|size:128',
            'face_descriptor.*' => 'numeric',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $key = 'face-login-attempts-' . $request->ip();
        $force = filter_var($request->input('force', false), FILTER_VALIDATE_BOOLEAN);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->logFaceAttempt($request, null, 'failed', null, null, 'Too many face login attempts.');

            return response()->json([
                'status' => false,
                'error' => 'Too many face login attempts. Please try again after 10 minutes.',
            ], 429);
        }

        $descriptor = $this->faceRecognition()->normalizeDescriptor($request->input('face_descriptor'));
        if (!$descriptor) {
            RateLimiter::hit($key, 600);
            $this->logFaceAttempt($request, null, 'failed', null, null, 'Invalid face descriptor payload.');

            return response()->json([
                'status' => false,
                'error' => 'Invalid face descriptor provided.',
            ], 422);
        }

        $faceRecognition = $this->faceRecognition();
        $staffCandidates = User::query()
            ->where('role', 'staff')
            ->where('isDeleted', 0)
            ->whereNotNull('face_descriptor')
            ->orderBy('id')
            ->get(['id', 'name', 'branch_id', 'role', 'isDeleted', 'face_descriptor']);

        $matchResult = $faceRecognition->resolveLoginMatch($descriptor, $staffCandidates);
        $bestMatch = $matchResult['match'] ?? null;

        if (($matchResult['reason'] ?? null) !== 'matched' || !$bestMatch) {
            RateLimiter::hit($key, 600);
            $this->logFaceAttempt(
                $request,
                $bestMatch['user'] ?? null,
                'failed',
                $bestMatch['distance'] ?? null,
                $bestMatch['confidence'] ?? null,
                $this->faceLoginFailureMessage($matchResult['reason'] ?? null)
            );

            return response()->json([
                'status' => false,
                'error' => $this->faceLoginFailureMessage($matchResult['reason'] ?? null),
            ], 401);
        }

        $staff = $bestMatch['user'];

        if ($locationValidation = $this->validateFaceLoginLocation($staff, (float) $request->input('latitude'), (float) $request->input('longitude'))) {
            $this->logFaceAttempt(
                $request,
                $staff,
                'failed',
                $bestMatch['distance'],
                $bestMatch['confidence'],
                $locationValidation
            );

            return response()->json([
                'status' => false,
                'error' => $locationValidation,
            ], 403);
        }

        Auth::guard('web')->login($staff, true);
        $request->session()->regenerate();
        RateLimiter::clear($key);

        $response = $this->buildAuthenticatedResponse($staff, $force, 'face');
        $this->logFaceAttempt(
            $request,
            $staff,
            'success',
            $bestMatch['distance'],
            $bestMatch['confidence'],
            'Staff face login successful.'
        );

        return $response;
    }

    protected function buildAuthenticatedResponse(User $user, bool $force = false, string $loginMethod = 'password')
    {
        if ((int) $user->isDeleted === 1) {
            Auth::guard('web')->logout();

            return response()->json([
                'status' => false,
                'error' => 'Your account is inactive , Please contact admin',
            ], 403);
        }

        $token = $user->createToken('LaravelPassportToken')->accessToken;
        $formattedPermissions = $this->formatPermissions($user);
        $redirect = route('auth.dashboard');

        $this->createLoginNotification($user);

        $attendanceMessage = null;

        if ($user->role === 'staff') {
            [$earlyReturn, $attendanceMessage] = $this->handleStaffAttendance($user, $force, $token, $formattedPermissions, $loginMethod);
            if ($earlyReturn) {
                return $earlyReturn;
            }

            $redirect = route('auth.profile');
        }

        return response()->json([
            'status' => true,
            'token' => $token,
            'user' => $user,
            'redirect' => $redirect,
            'permissions' => $formattedPermissions,
            'showAppointments' => ($user->role !== 'staff'),
            'login_method' => $loginMethod,
            'attendance_message' => $attendanceMessage,
        ]);
    }

    protected function formatPermissions(User $user): array
    {
        $permissions = $user->permissions()->with('module')->get();
        $formattedPermissions = [];

        foreach ($permissions as $permission) {
            $moduleName = $permission->module->module ?? 'Unknown';
            $formattedPermissions[$moduleName] = [
                'id' => $permission->id,
                'user_id' => $permission->user_id,
                'module_id' => $permission->module_id,
                'view' => $permission->view,
                'create' => $permission->add,
                'update' => $permission->edit,
                'delete' => $permission->delete,
                'created_at' => $permission->created_at,
            ];
        }

        return $formattedPermissions;
    }

    protected function handleStaffAttendance(
        User $user,
        bool $force,
        string $token,
        array $formattedPermissions,
        string $loginMethod
    ): array {
        $now         = now('Asia/Kolkata');
        $today       = $now->format('Y-m-d');
        $currentTime = $now->format('H:i:s');
        $dayOfWeek   = (int) $now->format('N'); // 7 = Sunday

        // ── Skip attendance marking on Sundays ──────────────────────
        if ($dayOfWeek === 7) {
            return [null, null];
        }

        // ── Determine initial status based on login time ────────────
        // >= 14:00 → immediately Half Day
        // else     → Present (may be downgraded at checkout)
        if ($now->gte($now->copy()->setTimeFromTimeString('14:00:00'))) {
            $initStatus = 'H';
            $attendanceLabel = 'Half Day';
        } else {
            $initStatus = 'P';
            $attendanceLabel = 'Present';
        }

        // ── Check for an ACTIVE session via LogAttendance ───────────
        $activeSession = LogAttendance::where('user_id', $user->id)
            ->where('check_date', $today)
            ->whereNull('checkout_out')
            ->first();

        if ($activeSession && !$force) {
            // Staff is already checked in — ask for confirmation
            return [
                response()->json([
                    'status'           => true,
                    'warning'          => true,
                    'message'          => 'You are already checked in today. Do you want to log in again and start a new session?',
                    'user'             => $user,
                    'token'            => $token,
                    'redirect'         => route('auth.profile'),
                    'permissions'      => $formattedPermissions,
                    'showAppointments' => false,
                    'login_method'     => $loginMethod,
                ]),
                null,
            ];
        }

        // ── Record a new LogAttendance session ──────────────────────
        LogAttendance::create([
            'user_id'      => $user->id,
            'check_date'   => $today,
            'check_in'     => $currentTime,
            'checkout_out' => null,
            'branch_id'    => $user->branch_id ?? '0',
        ]);

        // ── Update the daily Attendance summary row ─────────────────
        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            // First check-in of the day
            Attendance::create([
                'user_id'        => $user->id,
                'branch_id'      => $user->branch_id ?? '0',
                'date'           => $today,
                'check_in_time'  => $currentTime,
                'check_out_time' => null,
                'status'         => $initStatus,
            ]);

            $attendanceMessage = "✅ Welcome, {$user->name}! Attendance marked as {$attendanceLabel}.";
        } else {
            // Re-login / new session: update status and clear check_out
            $attendance->update([
                'check_out_time' => null,
                'status'         => $initStatus,
            ]);
            $attendanceMessage = "✅ Welcome back, {$user->name}! New session started as {$attendanceLabel}.";
        }

        return [null, $attendanceMessage];
    }


    protected function logFaceAttempt(
        Request $request,
        ?User $user,
        string $status,
        ?float $distance,
        ?float $confidence,
        string $message
    ): void {
        try {
            FaceLoginAudit::create([
                'user_id' => $user?->id,
                'branch_id' => $user?->branch_id,
                'status' => $status,
                'method' => 'face',
                'distance' => $distance,
                'confidence' => $confidence,
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'message' => $message,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Face login audit skipped: ' . $e->getMessage());
        }
    }

    protected function validateFaceLoginLocation(User $staff, float $latitude, float $longitude): ?string
    {
        $settingsBranchId = $staff->branch_id ?: $staff->id;
        $setting = Setting::where('branch_id', $settingsBranchId)->first();

        // 1️⃣  Check if location check is disabled globally for this branch
        if ($setting && $setting->location_check_enabled == 0) {
            return null; // Skip location validation completely
        }

        // 2️⃣ Check if the staff has a specific attendance location assigned
        if ($staff->attendance_address_id) {
            $location = \App\Models\AttendanceLocation::find($staff->attendance_address_id);
            if ($location && $location->latitude && $location->longitude) {
                $distanceInMeters = $this->calculateDistanceInMeters(
                    (float) $location->latitude,
                    (float) $location->longitude,
                    $latitude,
                    $longitude
                );

                $allowedRadius = $location->radius_meters ?: 200;

                if ($distanceInMeters > $allowedRadius) {
                    return "You are not within office premises. Staff login is only allowed within {$allowedRadius} meters of your assigned location ({$location->label}).";
                }
                return null;
            }
        }

        // 3️⃣ If no specific location assigned, fall back to branch default settings
        if (
            ! $setting
            || $setting->office_latitude  === null
            || $setting->office_longitude === null
            || (float) $setting->office_latitude  === 0.0
            || (float) $setting->office_longitude === 0.0
        ) {
            $setting = Setting::whereNotNull('office_latitude')
                ->whereNotNull('office_longitude')
                ->where('office_latitude',  '!=', 0)
                ->where('office_longitude', '!=', 0)
                ->orderByDesc('id')
                ->first();
        }

        if (
            ! $setting
            || $setting->office_latitude  === null
            || $setting->office_longitude === null
        ) {
            return 'Office location is not configured. Please contact admin.';
        }

        $distanceInMeters = $this->calculateDistanceInMeters(
            (float) $setting->office_latitude,
            (float) $setting->office_longitude,
            $latitude,
            $longitude
        );

        if ($distanceInMeters > 200) {
            return 'You are not within office premises. Staff login is only allowed within 200 meters of the office location.';
        }

        return null;
    }

    protected function calculateDistanceInMeters(
        float $officeLatitude,
        float $officeLongitude,
        float $employeeLatitude,
        float $employeeLongitude
    ): float {
        $earthRadius = 6371000;

        $latFrom = deg2rad($officeLatitude);
        $lonFrom = deg2rad($officeLongitude);
        $latTo = deg2rad($employeeLatitude);
        $lonTo = deg2rad($employeeLongitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(
            pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)
        ));

        return $angle * $earthRadius;
    }

    protected function faceRecognition(): FaceRecognitionService
    {
        return app(FaceRecognitionService::class);
    }

    protected function faceLoginFailureMessage(?string $reason): string
    {
        return match ($reason) {
            'ambiguous_match' => 'Face verification is too close to another staff record. Please contact admin and re-register your face.',
            default => 'Face not recognized. Please try again or use password.',
        };
    }

    private function createLoginNotification($user): void
    {
        if (!Schema::hasTable('notifications')) {
            return;
        }

        try {
            if (in_array($user->role, ['admin', 'staff'])) {
                $roleName = ucfirst($user->role);

                $loginMessage = match($user->role) {
                    'admin' => "Admin {$user->name} has successfully logged in",
                    'staff' => "Staff {$user->name} has successfully logged in",
                    default => "User {$user->name} has successfully logged in"
                };

                Notification::create([
                    'user_id'   => $user->id,
                    'type'      => 'login',
                    'title'     => "{$roleName} Login Successful",
                    'message'   => $loginMessage . ' at ' . now('Asia/Kolkata')->format('h:i A') . ' on ' . now('Asia/Kolkata')->format('d M Y'),
                    'link'      => '/profile',
                    'is_read'   => 0,
                    'is_sound'  => 0,
                    'branch_id' => $user->branch_id ?? 1,
                ]);
            } elseif ($user->role === 'vendor') {
                Notification::create([
                    'user_id'   => 1,
                    'type'      => 'vendor_login',
                    'title'     => 'Vendor Login Alert',
                    'message'   => "Vendor {$user->name} has successfully logged in at " . now('Asia/Kolkata')->format('h:i A') . ' on ' . now('Asia/Kolkata')->format('d M Y'),
                    'link'      => '/profile',
                    'is_read'   => 0,
                    'is_sound'  => 0,
                    'branch_id' => $user->branch_id ?? 1,
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Login notification skipped: ' . $e->getMessage());
        }
    }

    // Logout User
    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user && $user->role === 'staff') {
            $today = now('Asia/Kolkata')->format('Y-m-d');
            $time = now('Asia/Kolkata')->format('H:i:s');

            // ✅ Update the last user_attendance record for this user (if not checked out yet)
            $lastAttendance = LogAttendance::where('user_id', $user->id)
                ->where('check_date', $today)
                ->whereNull('checkout_out')
                ->latest('id')
                ->first();

            if ($lastAttendance) {
                $lastAttendance->update([
                    'checkout_out' => $time,
                ]);
            }

            // ✅ Update today's main attendance record
            $attendance = Attendance::where('user_id', $user->id)
                ->where('date', $today)
                ->first();

            if ($attendance) {
                $attendance->update([
                    'check_out_time' => $time,
                ]);
            }
        }

        // ✅ Standard logout process
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function logoutapi(Request $request)
    {
        $user = $request->user('api');

        if ($user && $user->role === 'staff') {
            $today = now('Asia/Kolkata')->format('Y-m-d');
            $time = now('Asia/Kolkata')->format('H:i:s');

            // ✅ Update last login record in user_attendance
            $lastAttendance = LogAttendance::where('user_id', $user->id)
                ->where('check_date', $today)
                ->whereNull('checkout_out')
                ->latest('id')
                ->first();

            if ($lastAttendance) {
                $lastAttendance->update([
                    'checkout_out' => $time,
                ]);
            }

            // ✅ Update today's main attendance record
            $attendance = Attendance::where('user_id', $user->id)
                ->where('date', $today)
                ->first();

            if ($attendance) {
                $attendance->update([
                    'check_out_time' => $time,
                ]);
            }
        }

        // ✅ Revoke access token (Passport)
        $request->user('api')->token()->revoke();

        return response()->json([
            'status' => true,
            'message' => 'Logout Successfully',
        ], 200);
    }


    public function dashboardApi(Request $request)
    {
        $user = Auth::guard('api')->user();
        $role = $user->role;

        // Default branch is the logged-in user's branch
        $BranchID = $user->id;

        // Admin can override with selected sub-admin
        $selectedSubAdminId = $request->query('selectedSubAdminId');

        if ($role === 'admin' && !empty($selectedSubAdminId)) {
            $subAdmin = User::where('id', $selectedSubAdminId)
                ->where('role', 'sub-admin')
                ->first();

            if ($subAdmin) {
                $BranchID = $subAdmin->id; // ✅ use branch_id, not id
            }
        } elseif ($role === 'sub-admin') {
            // Sub-admin: only their branch
            $BranchID = $user->id;
        } elseif ($role === 'staff') {
            // Staff: only their branch
            $BranchID = $user->id;
        }
        //  dd($BranchID);
        // dd($selectedSubAdminId);

        $currentYear = Carbon::now()->year;
        $previousYear = $currentYear - 1;
        $currentMonth = Carbon::now()->month;

        // ✅ Charts
        $salesChartThisMonth = $this->getSalesDataByMonth($currentMonth, $BranchID);
        $purchaseChartThisMonth = $this->getPurchaseDataByMonth($currentMonth, $BranchID);

        $salesChartThisYear = $this->getSalesDataByYear($currentYear, $BranchID);
        $salesChartPreviousYear = $this->getSalesDataByYear($previousYear, $BranchID);

        $purchaseChartThisYear = $this->getPurchaseDataByYear($currentYear, $BranchID);
        $purchaseChartPreviousYear = $this->getPurchaseDataByYear($previousYear, $BranchID);

        // ✅ Totals
        $totalPurchaseAmount = PurchaseInvoice::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->sum('grand_total');

        $totalSalesAmount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('entry_type', 'package')
            ->sum('total_amount');

        $totalExpenseAmount = Expense::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->sum('amount');


        $totalInvoiceAmount = CustomInvoice::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->sum('grand_total');

        // ✅ Counts
        $customerCount = User::where('role', 'customer')
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->count();


        $vendorCount = User::where('role', 'vendor')
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->count();

        $purchaseInvoiceCount = PurchaseInvoice::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->count();

        $salesInvoiceCount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('entry_type', 'package')
            ->count();

        // ✅ Recent Products
        $recentProducts = Product::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->latest()
            ->take(4)
            ->get();

        // ✅ Latest Sales (Package Bills only)
        $latestSales = DB::table('order_items')
            ->join('products', function ($join) {
                $join->on('order_items.product_id', '=', 'products.id')
                    ->where('products.isDeleted', '!=', 1);
            })
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', function ($join) use ($BranchID) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1)
                    ->where('orders.branch_id', '=', $BranchID)
                    ->where('orders.entry_type', '=', 'package');
            })
            ->where('order_items.isDeleted', '!=', 1)
            ->select(
                'order_items.*',
                'products.id as product_id',
                'products.SKU as product_code',
                'products.name as product_name',
                'products.images',
                'brands.name as brand_name',
                'categories.name as category_name',
                'orders.id as order_id',
                'orders.created_at as order_date',
                'orders.total_amount',
                'orders.payment_method',
                'orders.order_number'
            )
            ->orderBy('order_items.created_at', 'desc')
            ->limit(4)
            ->get();

        // ✅ Append image_url to each item
        $basePath = env('ImagePath', '/');

        $latestSales = $latestSales->map(function ($item) use ($basePath) {
            $decoded = json_decode($item->images, true);

            if (is_array($decoded)) {
                $item->image_url = array_map(function ($img) use ($basePath) {
                    return url($basePath . 'storage/' . $img);
                }, $decoded);
            } elseif ($item->images) {
                $item->image_url = [url($basePath . 'storage/' . $item->images)];
            } else {
                $item->image_url = [url($basePath . 'admin/assets/img/product/noimage.png')];
            }

            return $item;
        });

        // ✅ Latest Purchases
        $latestPurchases = DB::table('purchases as pur')
            ->leftJoin('products as pr', function ($join) {
                $join->on('pr.id', '=', 'pur.item')
                    ->where('pr.isDeleted', '!=', 1);
            })
            ->leftJoin('purchase_invoice as pi', 'pi.id', '=', 'pur.invoice_id')
            ->leftJoin('brands as br', 'pr.brand_id', '=', 'br.id')
            ->leftJoin('categories as cat', 'pr.category_id', '=', 'cat.id')
            ->where('pur.isDeleted', '!=', 1)
            ->where('pi.isDeleted', '!=', 1)
            ->where('pi.branch_id', '=', $BranchID)
            ->select(
                'pi.id as invoice_id',
                'pur.created_at as purchase_date',
                'pr.id as product_id',
                'pr.name as product_name',
                'pr.SKU as product_code',
                'pr.images',
                'cat.name as category_name',
                'br.name as brand_name',
                'pur.amount_total',
                'pi.invoice_number',
                'pi.grand_total'
            )
            ->orderBy('pur.created_at', 'desc')
            ->limit(4)
            ->get();

        // ✅ Append image_url to each purchase record
        $basePath = env('ImagePath', '/');

        $latestPurchases = $latestPurchases->map(function ($item) use ($basePath) {
            $decoded = json_decode($item->images, true);

            if (is_array($decoded)) {
                $item->image_url = array_map(function ($img) use ($basePath) {
                    return url($basePath . 'storage/' . $img);
                }, $decoded);
            } elseif ($item->images) {
                $item->image_url = [url($basePath . 'storage/' . $item->images)];
            } else {
                $item->image_url = [url($basePath . 'admin/assets/img/product/noimage.png')];
            }

            return $item;
        });
        // ✅ Monthly Sales Chart
        $salesData = DB::table('order_items')
            ->join('orders', function ($join) use ($BranchID) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1)
                    ->where('orders.branch_id', '=', $BranchID);
            })
            ->where('order_items.isDeleted', '!=', 1)
            ->select(DB::raw("MONTH(order_items.created_at) as month"), DB::raw("SUM(order_items.total_amount) as total"))
            ->groupBy(DB::raw("MONTH(order_items.created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $purchasesData = DB::table('purchases')
            ->leftJoin('purchase_invoice', function ($join) use ($BranchID) {
                $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
                    ->where('purchase_invoice.isDeleted', '!=', 1)
                    ->where('purchase_invoice.branch_id', '=', $BranchID);
            })
            ->where('purchases.isDeleted', '!=', 1)
            ->select(DB::raw("MONTH(purchases.created_at) as month"), DB::raw("SUM(purchases.amount_total) as total"))
            ->groupBy(DB::raw("MONTH(purchases.created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $salesChart = [];
        $purchaseChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $salesChart[] = (float) ($salesData[$m] ?? 0);
            $purchaseChart[] = (float) ($purchasesData[$m] ?? 0);
        }

        // ✅ Settings
        $settings = DB::table('settings')->where('branch_id', $BranchID)->first();
        $currencySymbol = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        return response()->json([
            'status' => true,
            'branch_id' => $BranchID,
            'data' => [
                'totals' => [
                    'purchase' => $totalPurchaseAmount,
                    'sales' => $totalSalesAmount,
                    'expense' => $totalExpenseAmount,
                ],
                'counts' => [
                    'customers' => $customerCount,
                    'vendors' => $vendorCount,
                    'purchaseInvoices' => $purchaseInvoiceCount,
                    'salesInvoices' => $salesInvoiceCount,
                ],
                'recentProducts' => $recentProducts,
                'latestSales' => $latestSales,
                'latestPurchases' => $latestPurchases,
                'charts' => [
                    'sales' => $salesChart,
                    'purchases' => $purchaseChart,
                    'salesThisYear' => $salesChartThisYear,
                    'salesPreviousYear' => $salesChartPreviousYear,
                    'purchaseThisYear' => $purchaseChartThisYear,
                    'purchasePreviousYear' => $purchaseChartPreviousYear,
                    'salesThisMonth' => $salesChartThisMonth,
                    'purchaseThisMonth' => $purchaseChartThisMonth,
                ],
                'currency' => [
                    'symbol' => $currencySymbol,
                    'position' => $currencyPosition,
                ],
            ]
        ], 200);
    }
    private function getSalesDataByMonth($month, $BranchID)
    {
        $salesData = DB::table('order_items')
            ->join('orders', function ($join) use ($BranchID) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1)
                    ->where('orders.branch_id', '=', $BranchID)
                    ->where('orders.entry_type', '=', 'package');
            })
            ->whereMonth('orders.created_at', $month)
            ->where('order_items.isDeleted', '!=', 1)
            ->select(
                DB::raw("DAY(orders.created_at) as day"),
                DB::raw("SUM(order_items.total_amount) as total")
            )
            ->groupBy(DB::raw("DAY(orders.created_at)"))
            ->pluck('total', 'day')
            ->toArray();

        $chartData = [];
        for ($d = 1; $d <= 31; $d++) {
            $chartData[] = (float) ($salesData[$d] ?? 0);
        }
        return $chartData;
    }

    private function getPurchaseDataByMonth($month, $BranchID)
    {
        $purchaseData = DB::table('purchases')
            ->join('purchase_invoice', function ($join) use ($BranchID) {
                $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
                    ->where('purchase_invoice.isDeleted', '!=', 1)
                    ->where('purchase_invoice.branch_id', '=', $BranchID);
            })
            ->whereMonth('purchases.created_at', $month)
            ->where('purchases.isDeleted', '!=', 1)
            ->select(
                DB::raw("DAY(purchases.created_at) as day"),
                DB::raw("SUM(purchases.amount_total) as total")
            )
            ->groupBy(DB::raw("DAY(purchases.created_at)"))
            ->pluck('total', 'day')
            ->toArray();

        $chartData = [];
        for ($d = 1; $d <= 31; $d++) {
            $chartData[] = (float) ($purchaseData[$d] ?? 0);
        }
        return $chartData;
    }

    private function getSalesDataByYear($year, $BranchID)
    {
        $salesData = DB::table('order_items')
            ->join('orders', function ($join) use ($BranchID) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1)
                    ->where('orders.branch_id', '=', $BranchID)
                    ->where('orders.entry_type', '=', 'package');
            })
            ->whereYear('orders.created_at', $year)
            ->where('order_items.isDeleted', '!=', 1)
            ->select(
                DB::raw("MONTH(orders.created_at) as month"),
                DB::raw("SUM(order_items.total_amount) as total")
            )
            ->groupBy(DB::raw("MONTH(orders.created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $chart = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart[] = (float) ($salesData[$m] ?? 0);
        }
        return $chart;
    }

    private function getPurchaseDataByYear($year, $BranchID)
    {
        $purchaseData = DB::table('purchases')
            ->join('purchase_invoice', function ($join) use ($BranchID) {
                $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
                    ->where('purchase_invoice.isDeleted', '!=', 1)
                    ->where('purchase_invoice.branch_id', '=', $BranchID);
            })
            ->whereYear('purchases.created_at', $year)
            ->where('purchases.isDeleted', '!=', 1)
            ->select(
                DB::raw("MONTH(purchases.created_at) as month"),
                DB::raw("SUM(purchases.amount_total) as total")
            )
            ->groupBy(DB::raw("MONTH(purchases.created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $chart = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart[] = (float) ($purchaseData[$m] ?? 0);
        }
        return $chart;
    }
}
