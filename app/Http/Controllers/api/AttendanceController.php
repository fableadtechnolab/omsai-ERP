<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        // dd($request->all());
        $today = Carbon::today()->toDateString();

        $request->validate([
            'id' => 'nullable|exists:attendances,id',
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date|before_or_equal:today',
            'status' => 'required|in:P,A,H',
            'extraday' => 'required|boolean',

            'check_in_time' => 'nullable',
            'check_out_time' => 'nullable',

            'reason' => $request->status === 'A'
                ? 'required|string|max:255'
                : 'nullable|string|max:255',
        ], [
            'user_id.required' => 'Staff name is required.',
            'user_id.exists' => 'Selected staff does not exist.',
            'date.before_or_equal' => 'You cannot mark attendance for a future date.',
            'reason.required' => 'Reason is required for Absent status.',
            'extraday.required' => 'Extraday field is required.',
        ]);


        $user = Auth::guard('api')->user();
        $userId = $user->id;

        if ($request->filled('selectedSubAdminId') && is_numeric($request->input('selectedSubAdminId'))) {
            $userId = (int) $request->input('selectedSubAdminId');
        }

        Attendance::updateOrCreate(
            ['user_id' => $request->user_id, 'date' => $request->date],
            [
                'branch_id' => $userId,
                'status' => $request->status,
                'check_in_time' => $request->check_in_time,
                'check_out_time' => $request->check_out_time,
                'reason' => $request->reason,
                'extraday' => $request->extraday,
            ]
        );

        return response()->json(['message' => 'Attendance saved successfully']);
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'start_date' => 'required|date_format:d/m/Y',
            'end_date' => 'required|date_format:d/m/Y',
            'status' => 'required|in:P,A,H',
            'extraday' => 'required|boolean',
            'check_in_time' => 'nullable',
            'check_out_time' => 'nullable',
            'reason' => $request->status === 'A' ? 'required|string|max:255' : 'nullable|string|max:255',
        ]);

        $user = Auth::guard('api')->user();
        $branchId = $user->id;
        $subAdminId = $request->input('selectedSubAdminId');

        if (!empty($subAdminId) && is_numeric($subAdminId)) {
            $branchId = (int) $subAdminId;
        }

        // Get staff IDs
        if ($request->filled('user_id')) {
            $staffIds = [$request->user_id];
        } else {
            $staffIds = User::where('role', 'staff')
                ->where('isDeleted', 0)
                ->where('branch_id', $branchId)
                ->pluck('id');
        }

        $startDate = Carbon::createFromFormat('d/m/Y', $request->start_date);
        $endDate = Carbon::createFromFormat('d/m/Y', $request->end_date);

        if ($endDate->lt($startDate)) {
            return response()->json([
                'errors' => [
                    'end_date' => ['The end date must be a date after or equal to start date.'],
                ],
            ], 422);
        }

        for ($date = clone $startDate; $date->lte($endDate); $date->addDay()) {
            $currentDate = $date->toDateString();
            foreach ($staffIds as $staffId) {
                Attendance::updateOrCreate(
                    ['user_id' => $staffId, 'date' => $currentDate],
                    [
                        'branch_id' => $branchId,
                        'status' => $request->status,
                        'check_in_time' => $request->check_in_time,
                        'check_out_time' => $request->check_out_time,
                        'reason' => $request->reason,
                        'extraday' => $request->extraday,
                    ]
                );
            }
        }

        return response()->json(['message' => 'All attendance saved successfully']);
    }

    public function staffCheckStatus(Request $request)
    {
        $userId = Auth::id();
        $today  = Carbon::today()->toDateString();

        // ── Use LogAttendance to detect an ACTIVE open session ─────────────
        $activeSession = \App\Models\LogAttendance::where('user_id', $userId)
            ->where('check_date', $today)
            ->whereNull('checkout_out')
            ->latest('id')
            ->first();

        if ($activeSession) {
            return response()->json([
                'status'        => 'checked_in',
                'check_in_time' => $activeSession->check_in,
            ]);
        }

        // No active session → show Check In (allow re-check-in after lunch etc.)
        return response()->json(['status' => 'not_checked_in']);
    }

    public function staffCheckIn(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'staff') {
            return response()->json(['error' => 'Only staff can check in.'], 403);
        }

        $today       = Carbon::today()->toDateString();
        $now         = Carbon::now('Asia/Kolkata');
        $currentTime = $now->format('H:i:s');

        // 🔹 Location validation
        $latitude  = $request->input('latitude');
        $longitude = $request->input('longitude');

        if ($latitude !== null && $longitude !== null) {
            $settingsBranchId = $user->branch_id ?: $user->id;
            $settings = \App\Models\Setting::where('branch_id', $settingsBranchId)->first();

            // 1️⃣ Skip if location check is disabled
            if (!($settings && $settings->location_check_enabled == 0)) {

                $checkLatitude = null;
                $checkLongitude = null;
                $allowedRadius = 200;
                $locationLabel = 'the office location';

                // 2️⃣ Check specific attendance location first
                if ($user->attendance_address_id) {
                    $location = \App\Models\AttendanceLocation::find($user->attendance_address_id);
                    if ($location && $location->latitude && $location->longitude) {
                        $checkLatitude = (float) $location->latitude;
                        $checkLongitude = (float) $location->longitude;
                        $allowedRadius = $location->radius_meters ?: 200;
                        $locationLabel = "your assigned location ({$location->label})";
                    }
                }

                // 3️⃣ Fallback to branch settings
                if ($checkLatitude === null || $checkLongitude === null) {
                    if (
                        ! $settings
                        || $settings->office_latitude  === null
                        || $settings->office_longitude === null
                        || (float) $settings->office_latitude  === 0.0
                        || (float) $settings->office_longitude === 0.0
                    ) {
                        $settings = \App\Models\Setting::whereNotNull('office_latitude')
                            ->whereNotNull('office_longitude')
                            ->where('office_latitude',  '!=', 0)
                            ->where('office_longitude', '!=', 0)
                            ->orderByDesc('id')
                            ->first();
                    }

                    if ($settings && $settings->office_latitude !== null && $settings->office_longitude !== null) {
                        $checkLatitude = (float) $settings->office_latitude;
                        $checkLongitude = (float) $settings->office_longitude;
                    }
                }

                if ($checkLatitude !== null && $checkLongitude !== null) {
                    $earthRadius = 6371000;
                    $latFrom = deg2rad($checkLatitude);
                    $lonFrom = deg2rad($checkLongitude);
                    $latTo   = deg2rad((float) $latitude);
                    $lonTo   = deg2rad((float) $longitude);
                    $latDelta = $latTo - $latFrom;
                    $lonDelta = $lonTo - $lonFrom;
                    $angle = 2 * asin(sqrt(
                        pow(sin($latDelta / 2), 2) +
                        cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)
                    ));
                    $distanceInMeters = $angle * $earthRadius;

                    if ($distanceInMeters > $allowedRadius) {
                        return response()->json([
                            'error' => "You are not within office premises. Clock-in is only allowed within {$allowedRadius} meters of {$locationLabel}.",
                        ], 403);
                    }
                } else {
                    return response()->json(['error' => 'Office location is not configured. Please contact admin.'], 403);
                }
            }
        }

        // Block if there is already an active (unclosed) session
        $activeSession = \App\Models\LogAttendance::where('user_id', $user->id)
            ->where('check_date', $today)
            ->whereNull('checkout_out')
            ->first();

        if ($activeSession) {
            return response()->json(['error' => 'Already checked in. Please check out first.'], 400);
        }

        // 🔹 Determine initial status based on check-in time
        //    >= 14:00 → Half Day immediately
        //    else     → Present (may be recalculated at checkout)
        if ($now->gte(Carbon::today('Asia/Kolkata')->setTime(14, 0, 0))) {
            $initStatus = 'H';
        } else {
            $initStatus = 'P';
        }

        // 🔹 Create a new LogAttendance session row
        \App\Models\LogAttendance::create([
            'user_id'      => $user->id,
            'check_date'   => $today,
            'check_in'     => $currentTime,
            'checkout_out' => null,
            'branch_id'    => $user->branch_id ?? 0,
        ]);

        // 🔹 Update daily Attendance summary
        $attendance = Attendance::firstOrCreate(
            ['user_id' => $user->id, 'date' => $today],
            ['branch_id' => $user->branch_id ?? 0, 'status' => 'A']
        );

        if (!$attendance->check_in_time) {
            // First check-in of the day
            $attendance->update(['check_in_time' => $currentTime, 'status' => $initStatus]);
        } else {
            // Re-check-in after lunch: clear check_out, update status
            $attendance->update(['check_out_time' => null, 'status' => $initStatus]);
        }

        $statusLabel = $initStatus === 'H' ? 'Half Day' : 'Present';

        return response()->json([
            'success'       => true,
            'message'       => "✅ Checked In at " . $now->format('h:i A') . " | {$statusLabel}",
            'check_in_time' => $currentTime,
            'status'        => $initStatus,
        ]);
    }

    public function staffCheckOut(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        $today       = Carbon::today()->toDateString();
        $now         = Carbon::now('Asia/Kolkata');
        $currentTime = $now->format('H:i:s');

        // ── Find the open session ─────────────────────────────────────────
        $activeSession = \App\Models\LogAttendance::where('user_id', $user->id)
            ->where('check_date', $today)
            ->whereNull('checkout_out')
            ->latest('id')
            ->first();

        if (!$activeSession) {
            return response()->json(['error' => 'Not checked in. Cannot check out.'], 400);
        }

        // Close this session
        $activeSession->update(['checkout_out' => $currentTime]);

        // ── Total hours: FIRST check-in of day → NOW, minus 30-min lunch ──
        $firstSession = \App\Models\LogAttendance::where('user_id', $user->id)
            ->where('check_date', $today)
            ->oldest('id')
            ->first();

        $firstCheckIn  = Carbon::parse($firstSession->check_in);
        $totalMinutes  = max(0, $firstCheckIn->diffInMinutes($now) - 30);
        $totalHours    = round($totalMinutes / 60, 2);

        // ── Status: Carbon-based grace-period or total-hour calculation ──────
        $graceCarbon    = Carbon::parse($firstSession->check_in)->setDate(
            (int) $now->format('Y'),
            (int) $now->format('m'),
            (int) $now->format('d')
        );
        $graceLimitTime = Carbon::today('Asia/Kolkata')->setTime(9, 45, 0);

        if ($graceCarbon->lte($graceLimitTime)) {
            // Checked in before or at grace time → full Present regardless of hours
            $status = 'P';
        } elseif ($totalHours >= 8) {
            $status = 'P';
        } elseif ($totalHours >= 4) {
            $status = 'HP';
        } else {
            $status = 'A';
        }

        // ── Update Attendance summary ─────────────────────────────────────
        $attendance = Attendance::where('user_id', $user->id)->where('date', $today)->first();
        if ($attendance) {
            $attendance->update([
                'check_out_time' => $currentTime,
                'work_hours'     => $totalHours,
                'status'         => $status,
            ]);
        }

        $statusLabel = ['P' => 'Present', 'HP' => 'Half Day', 'A' => 'Absent'][$status] ?? $status;

        return response()->json([
            'success'     => true,
            'message'     => "✅ Checked Out | {$totalHours} hrs | {$statusLabel}",
            'status'      => $status,
            'total_hours' => $totalHours,
        ]);
    }
}

