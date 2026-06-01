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

        $parseTimeStr = function($timeStr) {
            if (empty($timeStr)) return null;
            if (preg_match('/(\d+)h\s*(\d+)m/', $timeStr, $matches)) {
                return sprintf('%02d:%02d:00', $matches[1], $matches[2]);
            }
            return null;
        };

        $durationTime = $parseTimeStr($request->duration);
        $overtimeTime = $parseTimeStr($request->overtime);

        Attendance::updateOrCreate(
            ['user_id' => $request->user_id, 'date' => $request->date],
            [
                'branch_id' => $userId,
                'status' => $request->status,
                'check_in_time' => $request->check_in_time,
                'check_out_time' => $request->check_out_time,
                'reason' => $request->reason,
                'extraday' => $request->extraday,
                'duration' => $durationTime,
                'overtime' => $overtimeTime,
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

        $parseTimeStr = function($timeStr) {
            if (empty($timeStr)) return null;
            if (preg_match('/(\d+)h\s*(\d+)m/', $timeStr, $matches)) {
                return sprintf('%02d:%02d:00', $matches[1], $matches[2]);
            }
            return null;
        };

        $durationTime = $parseTimeStr($request->duration);
        $overtimeTime = $parseTimeStr($request->overtime);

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
                        'duration' => $durationTime,
                        'overtime' => $overtimeTime,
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

        // â”€â”€ Use LogAttendance to detect an ACTIVE open session â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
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

        // No active session â†’ show Check In (allow re-check-in after lunch etc.)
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

        // ðŸ”¹ Location validation â€” ONLY against assigned AttendanceLocation (never Settings)
        $latitude  = $request->input('latitude');
        $longitude = $request->input('longitude');

        // Only run location check if the staff has an assigned attendance location
        if ($user->attendance_address_id) {
            $location = \App\Models\AttendanceLocation::find($user->attendance_address_id);
           
            if ($location && $location->latitude && $location->longitude) {
                // We have an assigned location â€” now we NEED GPS from the device
                if ($latitude === null || $longitude === null) {
                    return response()->json([
                        'error' => 'Location access is required for check-in. Please allow location permission and try again.',
                    ], 403);
                }

                $allowedRadius = $location->radius_meters ?: 200;
              
                $locationLabel = $location->label ?: 'your assigned location';

                // Haversine distance calculation
                $earthRadius  = 6371000;
                $latFrom      = (float) $location->latitude;
                $lonFrom      = (float) $location->longitude;
                $latTo        = (float) $latitude;
                $lonTo        = (float) $longitude;

                $dLat = deg2rad($latTo - $latFrom);
                $dLon = deg2rad($lonTo - $lonFrom);
             

                $a = sin($dLat/2) * sin($dLat/2) +
                     cos(deg2rad($latFrom)) * cos(deg2rad($latTo)) *
                     sin($dLon/2) * sin($dLon/2);
                
               
                $c = 2 * atan2(sqrt($a), sqrt(1-$a));
            
                $distanceInMeters = $earthRadius * $c;
               
                if ($distanceInMeters > $allowedRadius) {
                    $distanceRounded = round($distanceInMeters);
                    return response()->json([
                        'error' => "You are not within office premises. Check-in is only allowed within {$allowedRadius} meters of {$locationLabel}. (Current distance: {$distanceRounded}m)",
                    ], 403);
                }
            }
            // If the assigned AttendanceLocation record doesn't have valid coordinates â€” allow check-in
        }
        // If no attendance_address_id assigned at all â€” allow check-in from anywhere

        // Block if there is already an active (unclosed) session
        $activeSession = \App\Models\LogAttendance::where('user_id', $user->id)
            ->where('check_date', $today)
            ->whereNull('checkout_out')
            ->first();

        if ($activeSession) {
            return response()->json(['error' => 'Already checked in. Please check out first.'], 400);
        }

        // ðŸ”¹ Determine initial status based on check-in time
        //    >= 14:00 â†’ Half Day immediately
        //    else     â†’ Present (may be recalculated at checkout)
        if ($now->gte(Carbon::today('Asia/Kolkata')->setTime(14, 0, 0))) {
            $initStatus = 'H';
        } else {
            $initStatus = 'P';
        }

        // ðŸ”¹ Create a new LogAttendance session row
        \App\Models\LogAttendance::create([
            'user_id'      => $user->id,
            'check_date'   => $today,
            'check_in'     => $currentTime,
            'checkout_out' => null,
            'branch_id'    => $user->branch_id ?? 0,
        ]);

        // ðŸ”¹ Update daily Attendance summary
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
            'message'       => "âœ… Checked In at " . $now->format('h:i A') . " | {$statusLabel}",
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

        // â”€â”€ Find the open session â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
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

        // â”€â”€ Calculate Overtime and required hours â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $setting = \App\Models\Setting::where('branch_id', $user->branch_id ?? 0)->first();
        
        // Parse required working hours from settings (default 8)
        $requiredHours = 8;
        if ($setting && $setting->working_hours) {
            $whParts = explode(':', $setting->working_hours);
            $requiredHours = (float)$whParts[0] + ((float)($whParts[1] ?? 0) / 60);
        }

        // â”€â”€ Total hours: FIRST check-in of day â†’ NOW â”€â”€
        $firstSession = \App\Models\LogAttendance::where('user_id', $user->id)
            ->where('check_date', $today)
            ->oldest('id')
            ->first();

        $firstCheckIn  = Carbon::parse($firstSession->check_in);
        // User expects raw diff to count towards working hours (e.g. 12:30 to 8:30 = 8 hours)
        // If you want to deduct lunch, you can, but for status check we should use the raw duration
        // or ensure that if raw duration >= required hours, they get Present.
        $rawMinutes    = max(0, $firstCheckIn->diffInMinutes($now));
        
        // If company wants to deduct lunch, they usually do it from work_hours, but let's 
        // calculate work hours properly. If rawMinutes > requiredHours + lunch, maybe? 
        // For now, let's keep work_hours as raw duration or user preferred 8 hours.
        // As per request: 12:30 to 8:30 is 8 hours complete. So no forced 30 min deduction.
        $totalHours    = round($rawMinutes / 60, 2);

        // â”€â”€ Status: Carbon-based grace-period or total-hour calculation â”€â”€â”€â”€â”€â”€
        $graceCarbon    = Carbon::parse($firstSession->check_in)->setDate(
            (int) $now->format('Y'),
            (int) $now->format('m'),
            (int) $now->format('d')
        );
        $graceLimitTime = Carbon::today('Asia/Kolkata')->setTime(9, 45, 0);

        if ($graceCarbon->lte($graceLimitTime)) {
            // Checked in before or at grace time â†’ full Present regardless of hours
            $status = 'P';
        } elseif ($totalHours >= $requiredHours) {
            $status = 'P';
        } elseif ($totalHours >= ($requiredHours / 2)) {
            $status = 'HP';
        } else {
            $status = 'A';
        }

        // Fallback to 9 if not set (8 hour shift + 1 hour grace)
        $overtimeAfter = $setting && $setting->overtime_after_hours ? (float) $setting->overtime_after_hours : $requiredHours;
        
        $overtimeHours = 0;
        if ($totalHours > $overtimeAfter) {
            $overtimeHours = round($totalHours - $overtimeAfter, 2);
        }

        // â”€â”€ Update Attendance summary â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $attendance = Attendance::where('user_id', $user->id)->where('date', $today)->first();
        if ($attendance) {
            $attendance->update([
                'check_out_time' => $currentTime,
                'work_hours'     => $totalHours,
                'overtime_hours' => $overtimeHours,
                'status'         => $status,
            ]);
        }

        $statusLabel = ['P' => 'Present', 'HP' => 'Half Day', 'A' => 'Absent'][$status] ?? $status;

        return response()->json([
            'success'     => true,
            'message'     => "âœ… Checked Out | {$totalHours} hrs | {$statusLabel}",
            'status'      => $status,
            'total_hours' => $totalHours,
        ]);
    }

    // =========================================================
    // MANAGE ATTENDANCE â€” Summary Table (Page 2)
    // GET /api/attendance/summary?month=5&year=2026
    // =========================================================
    public function summary(Request $request)
    {
        $user    = Auth::guard('api')->user();
        $role    = $user->role;
        $branchId = $user->id;

        $selectedSubAdminId = $request->query('selectedSubAdminId');
        if ($role === 'admin' && !empty($selectedSubAdminId) && is_numeric($selectedSubAdminId)) {
            $branchId = (int) $selectedSubAdminId;
        }

        $month = (int) $request->query('month', date('n'));
        $year  = (int) $request->query('year',  date('Y'));

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate   = Carbon::createFromDate($year, $month, 1)->endOfMonth();
        $totalDaysInMonth = $startDate->daysInMonth;

        // Get all staff for this branch
        $staffList = User::where('role', 'staff')
            ->where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->get(['id', 'name', 'profile_image']);

        $imagePath = env('ImagePath', '/');

        $summary = [];
        foreach ($staffList as $staff) {
            $attendances = Attendance::where('user_id', $staff->id)
                ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                ->get();

            $presentDays  = 0;
            $absentDays   = 0;
            $leaveDays    = 0;
            $totalWorkMin = 0;
            $totalOtMin   = 0;
            $totalLateMin = 0;

            foreach ($attendances as $att) {
                $status = $att->status ?? 'A';
                if ($status === 'P')       $presentDays += 1;
                elseif ($status === 'H')   $presentDays += 0.5;
                elseif ($status === 'A')   $absentDays  += 1;

                $wh = (float) ($att->work_hours ?? 0);
                $totalWorkMin += (int) round($wh * 60);

                $ot = (float) ($att->overtime_hours ?? 0);
                $totalOtMin += (int) round($ot * 60);

                // late_hours column may not exist â€” default 0
                $lh = (float) ($att->late_hours ?? 0);
                $totalLateMin += (int) round($lh * 60);
            }

            $fmt = fn(int $m) => ($m >= 60 ? floor($m / 60) . 'h ' . ($m % 60) . 'm' : '0h ' . $m . 'm');

            $photoUrl = $staff->profile_image
                ? url($imagePath . 'storage/' . $staff->profile_image)
                : url($imagePath . 'admin/assets/img/profiles/avatar-02.jpg');

            $summary[] = [
                'id'           => $staff->id,
                'name'         => ucwords($staff->name),
                'photo'        => $photoUrl,
                'total_days'   => $totalDaysInMonth,
                'present_days' => $presentDays,
                'work_hours'   => $fmt($totalWorkMin),
                'overtime'     => $fmt($totalOtMin),
                'late_hours'   => $fmt($totalLateMin),
                'leaves'       => $leaveDays,
                'absent'       => $absentDays,
            ];
        }

        return response()->json([
            'status'  => true,
            'summary' => $summary,
            'month'   => $month,
            'year'    => $year,
        ]);
    }

    // =========================================================
    // MANAGE ATTENDANCE â€” Employee Check-in History (Page 3)
    // GET /api/attendance/employee-history/{id}?month=5&year=2026
    // =========================================================
    public function employeeHistory(Request $request, $employee_id)
    {
        $user     = Auth::guard('api')->user();
        $role     = $user->role;
        $branchId = $user->id;

        $selectedSubAdminId = $request->query('selectedSubAdminId');
        if ($role === 'admin' && !empty($selectedSubAdminId) && is_numeric($selectedSubAdminId)) {
            $branchId = (int) $selectedSubAdminId;
        }

        $month = (int) $request->query('month', date('n'));
        $year  = (int) $request->query('year',  date('Y'));

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate   = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $employee = User::find($employee_id);
        if (!$employee) {
            return response()->json(['status' => false, 'message' => 'Employee not found.'], 404);
        }

        // Build a full calendar of days; show all days including week-off / absent
        $records = [];
        $allAttendances = Attendance::where('user_id', $employee_id)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get()
            ->keyBy('date');

        for ($day = clone $startDate; $day->lte($endDate); $day->addDay()) {
            $dateStr = $day->toDateString();
            $att     = $allAttendances->get($dateStr);
            $status  = $att->status ?? null;

            // Determine display status label
            $isSunday = $day->dayOfWeek === Carbon::SUNDAY;
            $isFuture = $day->isAfter(Carbon::today());

            if ($isSunday && !$att)       $statusLabel = 'Week Off';
            elseif (!$att && $isFuture)   $statusLabel = '-';
            elseif (!$att)                $statusLabel = 'absent';
            elseif ($status === 'P')      $statusLabel = 'present';
            elseif ($status === 'H')      $statusLabel = 'Half Day';
            elseif ($status === 'A')      $statusLabel = 'absent';
            else                          $statusLabel = $status ?? '-';

            $wh = ($att && $att->work_hours > 0)
                ? ((int) floor($att->work_hours) . 'h ' . (int) round(fmod($att->work_hours, 1) * 60) . 'm')
                : '-';
            $ot = ($att && $att->overtime_hours > 0)
                ? ((int) floor($att->overtime_hours) . 'h ' . (int) round(fmod($att->overtime_hours, 1) * 60) . 'm')
                : '-';
            $late = ($att && isset($att->late_hours) && $att->late_hours > 0)
                ? ((int) floor($att->late_hours) . 'h ' . (int) round(fmod($att->late_hours, 1) * 60) . 'm')
                : '-';

            $records[] = [
                'date'      => $day->format('M d, Y'),
                'check_in'  => $att->check_in_time  ?? '-',
                'check_out' => $att->check_out_time ?? '-',
                'work_hours'=> $wh,
                'overtime'  => $ot,
                'late'      => $late,
                'status'    => $statusLabel,
            ];
        }

        // Reverse so most recent day is first
        $records = array_reverse($records);

        return response()->json([
            'status'   => true,
            'employee' => ucwords($employee->name),
            'records'  => $records,
        ]);
    }

    // CALENDAR VIEW — GET /api/attendance/getAttendance/{month}/{year}
    public function getAttendance($month, $year)
    {
        $user     = Auth::user();
        $role     = $user->role;
        $branchId = $user->id;
        $subAdminId = session('selectedSubAdminId');
        if ($role === 'admin' && !empty($subAdminId) && is_numeric($subAdminId)) {
            $branchId = (int) $subAdminId;
        }
        $month = (int) $month;
        $year  = (int) $year;
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate   = Carbon::createFromDate($year, $month, 1)->endOfMonth();
        if ($role === 'staff') {
            $staffList = User::where('id', $user->id)->get();
        } else {
            $staffList = User::where('role', 'staff')->where('isDeleted', 0)->where('branch_id', $branchId)->orderBy('name')->get();
        }
        $imagePath = rtrim(env('ImagePath', '/'), '/');
        $staffIds  = $staffList->pluck('id')->toArray();
        $allAttendances = Attendance::whereIn('user_id', $staffIds)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get()->groupBy('user_id');
        $statusMap = ['P' => 'present', 'A' => 'absent', 'H' => 'half-day'];
        $users = $staffList->map(function ($staff) use ($allAttendances, $imagePath, $statusMap) {
            $profileImage = $staff->profile_image;
            if ($profileImage) {
                $cleanPath = ltrim($profileImage, '/');
                $imageUrl = (str_starts_with($cleanPath, 'storage/') || str_starts_with($cleanPath, 'upload/'))
                    ? $imagePath . '/' . $cleanPath
                    : $imagePath . '/storage/' . $cleanPath;
            } else {
                $imageUrl = null;
            }
            $attendanceRecords = ($allAttendances[$staff->id] ?? collect())->map(function ($att) use ($statusMap) {
                $status  = $statusMap[$att->status ?? 'A'] ?? 'absent';
                $isLate  = (!empty($att->late_hours) && $att->late_hours > 0) ? 1 : 0;
                $overtime = '00:00:00';
                if (!empty($att->overtime_hours) && $att->overtime_hours > 0) {
                    $h = (int) floor($att->overtime_hours);
                    $m = (int) round(fmod($att->overtime_hours, 1) * 60);
                    $overtime = sprintf('%02d:%02d:00', $h, $m);
                }
                return [
                    'id' => $att->id, 'user_id' => $att->user_id, 'date' => $att->date,
                    'status' => $status, 'check_in_time' => $att->check_in_time,
                    'check_out_time' => $att->check_out_time,
                    'check_in_location_name' => $att->check_in_location ?? $att->location_name ?? null,
                    'check_out_location_name' => $att->check_out_location ?? $att->location_name ?? null,
                    'work_hours' => $att->work_hours ?? '00:00:00',
                    'overtime' => $overtime, 'is_late' => $isLate, 'late_minutes' => 0,
                ];
            })->values()->toArray();
            return ['user_id' => $staff->id, 'employee_name' => ucwords($staff->name), 'profile_image' => $imageUrl, 'attendance' => $attendanceRecords];
        })->values()->toArray();
        $holidays = [];
        if (class_exists('\App\Models\Holiday')) {
            try { $holidays = \App\Models\Holiday::whereBetween('holiday_date', [$startDate->toDateString(), $endDate->toDateString()])->get(['holiday_date', 'title'])->toArray(); } catch (\Exception $e) { $holidays = []; }
        }
        $settings = \App\Models\Setting::where('branch_id', $branchId)->first();
        $saturdayOffDates = [];
        $sundayOffDates = [];
        for ($day = clone $startDate; $day->lte($endDate); $day->addDay()) {
            if ($day->dayOfWeek === Carbon::SATURDAY) {
                $satOff = $settings->saturday_off ?? 'no';
                if ($this->isWeeklyOffEnabled($satOff)) {
                    $saturdayOffDates[] = $day->toDateString();
                }
            }
            if ($day->dayOfWeek === Carbon::SUNDAY) {
                $sunOff = $settings->sunday_off ?? 'yes';
                if ($this->isWeeklyOffEnabled($sunOff)) {
                    $sundayOffDates[] = $day->toDateString();
                }
            }
        }
        $shopAddress = $settings ? ($settings->address ?? '') : '';
        return response()->json(['status' => 'success', 'data' => ['users' => $users, 'holidays' => $holidays, 'saturdayOffDates' => $saturdayOffDates, 'sundayOffDates' => $sundayOffDates, 'shop_address' => $shopAddress]]);
    }

    // CALENDAR EDIT — GET /api/attendance/day-records
    public function dayRecords(Request $request)
    {
        $userId = $request->query('user_id');
        $date   = $request->query('date');
        $records = Attendance::where('user_id', $userId)->whereDate('date', $date)->get()->map(function ($att) {
            $statusMap = ['P' => 'present', 'A' => 'absent', 'H' => 'half-day'];
            $status = $statusMap[$att->status ?? 'A'] ?? 'absent';
            $overtime = '00:00:00';
            if (!empty($att->overtime_hours) && $att->overtime_hours > 0) {
                $h = (int) floor($att->overtime_hours); $m = (int) round(fmod($att->overtime_hours, 1) * 60);
                $overtime = sprintf('%02d:%02d:00', $h, $m);
            }
            $duration = null;
            if ($att->check_in_time && $att->check_out_time) {
                try { $mins = Carbon::parse($att->check_in_time)->diffInMinutes(Carbon::parse($att->check_out_time)); $duration = floor($mins / 60) . 'h ' . ($mins % 60) . 'm'; } catch (\Exception $e) {}
            }
            return ['id' => $att->id, 'user_id' => $att->user_id, 'date' => $att->date, 'status' => $status,
                'check_in_time' => $att->check_in_time, 'check_out_time' => $att->check_out_time,
                'check_in_location_name' => $att->check_in_location ?? $att->location_name ?? null,
                'check_out_location_name' => $att->check_out_location ?? $att->location_name ?? null,
                'duration' => $duration, 'overtime' => $overtime, 'extraday' => $att->extraday];
        })->values()->toArray();
        return response()->json(['status' => 'success', 'data' => $records]);
    }

    // CALENDAR EDIT — POST /api/attendance/update-day-records
    public function updateDayRecords(Request $request)
    {
        $userId  = $request->input('user_id'); $date = $request->input('date');
        $status  = $request->input('status');  $records = $request->input('records', []);
        $extraday = $request->input('extraday', 0);
        $statusMap = ['present' => 'P', 'absent' => 'A', 'half-day' => 'H'];
        $dbStatus = $statusMap[$status] ?? 'A';
        if (empty($records)) return response()->json(['status' => 'error', 'message' => 'No records provided.'], 422);
        foreach ($records as $rec) {
            $recordId = $rec['id'] ?? null; $checkIn = $rec['check_in_time'] ?: null; $checkOut = $rec['check_out_time'] ?: null;
            if ($recordId && $recordId !== 'new') {
                $att = Attendance::find($recordId);
                if ($att) $att->update(['status' => $dbStatus, 'check_in_time' => $checkIn, 'check_out_time' => $checkOut, 'extraday' => $extraday]);
            } else {
                Attendance::updateOrCreate(['user_id' => $userId, 'date' => $date], ['status' => $dbStatus, 'check_in_time' => $checkIn, 'check_out_time' => $checkOut, 'branch_id' => Auth::user()->id ?? 0, 'extraday' => $extraday]);
            }
        }
        return response()->json(['status' => 'success', 'message' => 'Attendance updated successfully.']);
    }

    // CALENDAR BULK — POST /api/attendance/bulk-update
    public function bulkUpdate(Request $request)
    {
        $fromDate = $request->input('from_date'); $toDate = $request->input('to_date');
        $status   = $request->input('status');    $checkIn = $request->input('check_in_time') ?: null; $checkOut = $request->input('check_out_time') ?: null;
        $statusMap = ['present' => 'P', 'absent' => 'A', 'half-day' => 'H'];
        $dbStatus  = $statusMap[$status] ?? 'A';
        $user = Auth::user(); $branchId = $user->id; $subAdminId = session('selectedSubAdminId');
        if ($user->role === 'admin' && !empty($subAdminId)) $branchId = (int) $subAdminId;
        $staffIds = User::where('role', 'staff')->where('isDeleted', 0)->where('branch_id', $branchId)->pluck('id');
        $start = Carbon::parse($fromDate); $end = Carbon::parse($toDate);
        for ($day = clone $start; $day->lte($end); $day->addDay()) {
            $dateStr = $day->toDateString();
            foreach ($staffIds as $staffId) {
                Attendance::updateOrCreate(['user_id' => $staffId, 'date' => $dateStr], ['status' => $dbStatus, 'check_in_time' => $checkIn, 'check_out_time' => $checkOut, 'branch_id' => $branchId]);
            }
        }
        return response()->json(['status' => 'success', 'message' => 'Bulk attendance updated successfully.']);
    }

    private function isWeeklyOffEnabled(mixed $value): bool
    {
        return in_array(strtolower((string) $value), ['yes', '1', 'true'], true)
            || $value === 1
            || $value === true;
    }
}
