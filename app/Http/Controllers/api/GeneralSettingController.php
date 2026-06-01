<?php
namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use App\Models\AttendanceLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class GeneralSettingController extends Controller
{
    private const GEOCODING_USER_AGENT = 'omsai-erp/1.0';

    public function show(Request $request)
    {
        $user         = Auth::guard('api')->user();
        $role         = $user->role;
        $userBranchId = $user->id;
        $BranchId     = $user->branch_id;

        $selectedSubAdminId = $request->query('selectedSubAdminId');

        if ($role === 'admin' && ! empty($selectedSubAdminId)) {
            $subAdmin = User::where('id', $selectedSubAdminId)->first();
            // dd($subAdmin);
            if (! $subAdmin) {
                $selectedSubAdminId = $userBranchId;
            } else {
                $selectedSubAdminId = $subAdmin->id;
            }
        } else {
            $selectedSubAdminId = $userBranchId;
        }
        // dd($selectedSubAdminId);
        // Common: fetch settings (filter by branch if needed)
        $settings = Setting::where('branch_id', $selectedSubAdminId)->first();
        $attendanceLocations = AttendanceLocation::where('branch_id', $selectedSubAdminId)->get();

        return response()->json([
            'status'              => true,
            'settings'            => $settings,
            'attendanceLocations' => $attendanceLocations,
        ]);
    }

    public function update(Request $request)
    {
        $user         = Auth::guard('api')->user();
        $role         = $user->role;
        $userBranchId = $user->id;

        $selectedSubAdminId = $request->selectedSubAdminId;

        if ($role === 'admin' && ! empty($selectedSubAdminId)) {
            $subAdmin = User::where('id', $selectedSubAdminId)->first();
            if (! $subAdmin) {
                // ✅ BUG FIX: was setting to $subAdmin->id when $subAdmin is null
                $selectedSubAdminId = $userBranchId;
            } else {
                $selectedSubAdminId = $subAdmin->id;
            }
        } else {
            $selectedSubAdminId = $userBranchId;
        }

        $request->validate([
            'shop_name'         => 'required|string',
            'gst_num'           => 'nullable',
            'cin_number'        => 'nullable|string',
            'low_stock'         => 'nullable',
            'state_code'        => 'nullable',
            'email'             => 'required|email',
            'phone'             => 'required',
            'address'           => 'required|string',
            'office_latitude'   => 'nullable',
            'office_longitude'  => 'nullable',
            'office_radius'     => 'nullable|numeric|min:0',
            'currency_symbol'   => 'required|string',
            'currency_position' => 'required|string',
            'logo'              => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'favicon'           => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'qr_code'           => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'bank_name'         => 'required|string',
            'branch'            => 'required|string',
            'ac_no'             => 'required|string',
            'ifsc_code'         => 'required|string',
            'pan_card'          => 'nullable|string',
            'upi_details'       => 'nullable|string',
            'working_hours'     => 'nullable|numeric|min:0',
            'sunday_off'        => 'nullable|in:yes,no',
            'grace_period'      => 'nullable|numeric|min:0',
            'lunch_break'       => 'nullable|numeric|min:0',
            'open_time'         => 'nullable|date_format:H:i',
            'close_time'        => 'nullable|date_format:H:i',
            'invoice_size'      => 'nullable|in:small,big',
            'send_mail'         => 'nullable|boolean',
            'financial_year'    => 'nullable|boolean',
            'tds_apply'         => 'nullable|boolean',
        ]);

        // Fetch or create branch-specific settings
        $settings = Setting::where('branch_id', $selectedSubAdminId)->first();

        // ✅ Capture existing values BEFORE any changes
        $existingAddress   = $settings?->address;
        $existingLatitude  = $settings?->office_latitude;
        $existingLongitude = $settings?->office_longitude;

        if (! $settings) {
            $settings            = new Setting();
            $settings->branch_id = $selectedSubAdminId;
        }

        $settings->gst_num           = $request->gst_num;
        $settings->cin_number        = $request->cin_number;
        $settings->low_stock         = $request->low_stock;
        $settings->name              = $request->shop_name;
        $settings->email             = $request->email;
        $settings->phone             = $request->phone;
        $settings->state_code        = $request->state_code;
        $settings->address           = $request->address;
        $settings->office_radius     = $request->has('office_radius') ? (int) $request->office_radius : 200;
        $settings->currency_position = $request->currency_position;
        $settings->currency_symbol   = $request->currency_symbol;
        $settings->bank_name         = $request->bank_name;
        $settings->branch            = $request->branch;
        $settings->ac_no             = $request->ac_no;
        $settings->ifsc_code         = $request->ifsc_code;
        $settings->pan_card          = $request->pan_card;
        $settings->upi_details       = $request->upi_details;
        $settings->working_hours     = $request->working_hours;
        $settings->sunday_off        = $request->sunday_off;
        $settings->grace_period      = $request->grace_period;
        $settings->lunch_break       = $request->lunch_break;
        $settings->open_time         = $request->open_time;
        $settings->close_time        = $request->close_time;
        $settings->invoice_size      = $request->invoice_size;
        $settings->send_mail = $request->has('send_mail')
            ? (int) $request->send_mail
            : ($settings->send_mail ?? 1);
        $settings->financial_year = $request->has('financial_year')
            ? (int) $request->financial_year
            : ($settings->financial_year ?? 1);
        $settings->tds_apply = $request->has('tds_apply')
            ? (int) $request->tds_apply
            : ($settings->tds_apply ?? 1);

        if ($request->hasFile('logo')) {
            $logoPath       = $request->file('logo')->store('logos', 'public');
            $settings->logo = $logoPath;
        }

        if ($request->hasFile('favicon')) {
            $faviconPath       = $request->file('favicon')->store('favicons', 'public');
            $settings->favicon = $faviconPath;
        }

        if ($request->hasFile('qr_code')) {
            $qr_code           = $request->file('qr_code')->store('qr_codes', 'public');
            $settings->qr_code = $qr_code;
        }

        // ✅ FIX: Single clean coordinate block — uses $existingLatitude/$existingLongitude
        //    captured ABOVE before the new-Setting branch, never re-read from $settings.
        $addressChanged = trim((string) $request->address) !== trim((string) $existingAddress);
        
        $manualLat = $request->filled('office_latitude') ? (float) $request->office_latitude : null;
        $manualLon = $request->filled('office_longitude') ? (float) $request->office_longitude : null;
        $hasManualCoords = $manualLat !== null && $manualLon !== null && $manualLat !== 0.0 && $manualLon !== 0.0;

        if ($hasManualCoords) {
            // 1. If valid coordinates are provided in the request (manually typed or frontend geocoded), use them.
            $settings->office_latitude  = $manualLat;
            $settings->office_longitude = $manualLon;
        } elseif (! $addressChanged
            && ! empty($existingLatitude)
            && ! empty($existingLongitude)
            && (float) $existingLatitude  !== 0.0
            && (float) $existingLongitude !== 0.0
        ) {
            // 2. Address is unchanged and we already have real coords — preserve them.
            $settings->office_latitude  = (float) $existingLatitude;
            $settings->office_longitude = (float) $existingLongitude;
        } else {
            // 3. Address changed, or coords are missing/zero — resolve fresh.
            $coordinates = $this->resolveOfficeCoordinates($request, $existingAddress);
            $settings->office_latitude  = $coordinates['latitude'];
            $settings->office_longitude = $coordinates['longitude'];
        }

        // ✅ FIX: Save exactly once.
        $settings->save();

        // ✅ Automatically sync Shop Address to Attendance Locations
        $mainLocation = \App\Models\AttendanceLocation::where('branch_id', $selectedSubAdminId)->first();
        if (!$mainLocation) {
            $mainLocation = new \App\Models\AttendanceLocation();
            $mainLocation->branch_id = $selectedSubAdminId;
        }
        $mainLocation->label = $settings->name ?: 'Main Branch';
        $mainLocation->address = $settings->address;
        $mainLocation->latitude = $settings->office_latitude;
        $mainLocation->longitude = $settings->office_longitude;
        $mainLocation->radius_meters = $settings->office_radius ?: 200;
        $mainLocation->save();

        return response()->json([
            'status'   => true,
            'message'  => 'Settings updated successfully',
            'settings' => $settings,
        ]);
    }

    public function geocodeAddress(Request $request)
    {
        $validated = $request->validate([
            'address' => 'required|string',
        ]);

        $coordinates = $this->fetchCoordinatesFromAddress($validated['address']);

        if (! $coordinates) {
            return response()->json([
                'status'  => false,
                // 'message' => 'Unable to fetch coordinates for the provided address.',
            ], 422);
        }

        return response()->json([
            'status'      => true,
            'message'     => 'Coordinates fetched successfully.',
            'coordinates' => $coordinates,
        ]);
    }

    public function updateCompanyRules(Request $request)
    {
        $user               = Auth::guard('api')->user();
        $role               = $user->role;
        $userBranchId       = $user->id;
        $selectedSubAdminId = $request->selectedSubAdminId;

        // 🔹 Role-based branch selection
        if ($role === 'admin' && ! empty($selectedSubAdminId)) {
            $subAdmin = User::where('id', $selectedSubAdminId)->first();
            if ($subAdmin) {
                $selectedSubAdminId = $subAdmin->id;
            }
        } else {
            $selectedSubAdminId = $userBranchId;
        }

        // 🔹 Validation
        $validator = Validator::make($request->all(), [
            'working_hours'          => 'required',
            'sunday_off'             => 'required|in:yes,no',
            'saturday_off'           => 'required|in:yes,no',
            'grace_period'           => 'required',
            'lunch_break'            => 'nullable',
            'open_time'              => 'required|date_format:H:i',
            'close_time'             => 'required|date_format:H:i',
            'location_check_enabled' => 'nullable|boolean',
            'attendance_locations'   => 'nullable|string', // Will be JSON string
            'overtime_after_hours'   => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // 🔹 Fetch Setting for Branch
        $settings = Setting::where('branch_id', $selectedSubAdminId)->first();

        if (! $settings) {
            return response()->json([
                'status'  => false,
                'message' => 'Settings not found for this branch',
            ], 404);
        }

        // 🔹 Update Company Rules
        $settings->update([
            'working_hours'          => $request->working_hours,
            'sunday_off'             => $request->sunday_off,
            'saturday_off'           => $request->saturday_off,
            'grace_period'           => $request->grace_period,
            'lunch_break'            => $request->lunch_break,
            'open_time'              => $request->open_time,
            'close_time'             => $request->close_time,
            'location_check_enabled' => $request->boolean('location_check_enabled'),
            'overtime_after_hours'   => $request->overtime_after_hours,
        ]);

        // 🔹 Update Attendance Locations
        if ($request->has('attendance_locations')) {
            $locations = json_decode($request->attendance_locations, true);
            if (is_array($locations)) {
                $existingLocationIds = AttendanceLocation::where('branch_id', $selectedSubAdminId)->pluck('id')->toArray();
                $incomingLocationIds = [];

                foreach ($locations as $loc) {
                    if (!empty($loc['id']) && in_array($loc['id'], $existingLocationIds)) {
                        // Update existing
                        AttendanceLocation::where('id', $loc['id'])->update([
                            'label'         => $loc['label'] ?? null,
                            'address'       => $loc['address'] ?? null,
                            'latitude'      => $loc['latitude'] ?? null,
                            'longitude'     => $loc['longitude'] ?? null,
                            'radius_meters' => $loc['radius_meters'] ?? 200,
                        ]);
                        $incomingLocationIds[] = $loc['id'];
                    } else {
                        // Create new
                        $newLoc = AttendanceLocation::create([
                            'branch_id'     => $selectedSubAdminId,
                            'label'         => $loc['label'] ?? null,
                            'address'       => $loc['address'] ?? null,
                            'latitude'      => $loc['latitude'] ?? null,
                            'longitude'     => $loc['longitude'] ?? null,
                            'radius_meters' => $loc['radius_meters'] ?? 200,
                        ]);
                        $incomingLocationIds[] = $newLoc->id;
                    }
                }

                // Delete missing locations
                $locationsToDelete = array_diff($existingLocationIds, $incomingLocationIds);
                if (!empty($locationsToDelete)) {
                    AttendanceLocation::whereIn('id', $locationsToDelete)->delete();
                }
            }
        }

        return response()->json([
            'status'              => true,
            'message'             => 'Company rules updated successfully',
            'data'                => $settings,
            'attendanceLocations' => AttendanceLocation::where('branch_id', $selectedSubAdminId)->get(),
        ]);
    }

    private function fetchCoordinatesFromAddress(string $address): ?array
    {
        $trimmedAddress = trim($address);

        if ($trimmedAddress === '') {
            return null;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => config('app.name')
                        ? strtolower(str_replace(' ', '-', config('app.name'))) . '/1.0'
                        : self::GEOCODING_USER_AGENT,
                ])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q'              => $trimmedAddress,
                    'format'         => 'jsonv2',
                    'limit'          => 1,
                    'addressdetails' => 1,
                ]);

            if (! $response->successful()) {
                Log::warning('Address geocoding failed.', [
                    'address' => $trimmedAddress,
                    'status'  => $response->status(),
                ]);

                return null;
            }

            $result = $response->json();

            if (empty($result[0]['lat']) || empty($result[0]['lon'])) {
                return null;
            }

            return [
                'latitude'  => round((float) $result[0]['lat'], 7),
                'longitude' => round((float) $result[0]['lon'], 7),
            ];
        } catch (\Throwable $exception) {
            Log::warning('Address geocoding exception.', [
                'address' => $trimmedAddress,
                'error'   => $exception->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Resolve the office coordinates for the save operation.
     *
     * Priority order:
     *   1. Manual lat/lon present in the request  → use them directly.
     *   2. Geocode the address via Nominatim API.
     *   3. API fails or returns empty             → default fallback (21.193015, 72.799163).
     *
     * ✅ This method ALWAYS returns real numeric coordinates — NEVER null and NEVER 0.
     */
    private function resolveOfficeCoordinates(Request $request, ?string $existingAddress): array
    {
        // Default fallback coordinates (Surat, Gujarat) — used when everything else fails.
        $defaultLatitude  = 21.193015;
        $defaultLongitude = 72.799163;

        // 1️⃣  If the caller explicitly sent valid manual coordinates, use them immediately.
        $manualLatitude  = $request->filled('office_latitude')  ? round((float) $request->office_latitude,  7) : null;
        $manualLongitude = $request->filled('office_longitude') ? round((float) $request->office_longitude, 7) : null;

        if ($manualLatitude !== null && $manualLongitude !== null
            && $manualLatitude  !== 0.0
            && $manualLongitude !== 0.0
        ) {
            return [
                'latitude'  => $manualLatitude,
                'longitude' => $manualLongitude,
            ];
        }

        // 2️⃣  Try geocoding the address via the Nominatim API.
        try {
            $coordinates = $this->fetchCoordinatesFromAddress((string) $request->address);

            if ($coordinates
                && isset($coordinates['latitude'], $coordinates['longitude'])
                && (float) $coordinates['latitude']  !== 0.0
                && (float) $coordinates['longitude'] !== 0.0
            ) {
                return $coordinates;
            }
        } catch (\Throwable $e) {
            Log::warning('resolveOfficeCoordinates: geocoding threw an exception.', [
                'address' => $request->address,
                'error'   => $e->getMessage(),
            ]);
        }

        // 3️⃣  Geocoding failed — log it and return the safe default. Never return 0 or null.
        Log::warning('resolveOfficeCoordinates: geocoding returned no valid result. Using default coordinates.', [
            'address'          => $request->address,
            'manual_latitude'  => $manualLatitude,
            'manual_longitude' => $manualLongitude,
        ]);

        return [
            'latitude'  => $defaultLatitude,
            'longitude' => $defaultLongitude,
        ];
    }
}
