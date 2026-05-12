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

        // Block if there is already an active (unclosed) session
        $activeSession = \App\Models\LogAttendance::where('user_id', $user->id)
            ->where('check_date', $today)
            ->whereNull('checkout_out')
            ->first();

        if ($activeSession) {
            return response()->json(['error' => 'Already checked in. Please check out first.'], 400);
        }

        // ── Create a new LogAttendance session row ────────────────────────
        \App\Models\LogAttendance::create([
            'user_id'      => $user->id,
            'check_date'   => $today,
            'check_in'     => $currentTime,
            'checkout_out' => null,
            'branch_id'    => $user->branch_id ?? 0,
        ]);

        // ── Update daily Attendance summary ───────────────────────────────
        // Always start as 'P' — will be downgraded to 'HP' or 'A' at checkout
        // if total worked hours are insufficient (after grace-period check-in)
        $initStatus = 'P';

        $attendance = Attendance::firstOrCreate(
            ['user_id' => $user->id, 'date' => $today],
            ['branch_id' => $user->branch_id ?? 0, 'status' => 'A']
        );

        if (!$attendance->check_in_time) {
            // First check-in of the day
            $attendance->update(['check_in_time' => $currentTime, 'status' => $initStatus]);
        } else {
            // Re-check-in after lunch: clear check_out so day is still "open"
            $attendance->update(['check_out_time' => null]);
        }

        return response()->json([
            'success'       => true,
            'message'       => '✅ Checked In at ' . $now->format('h:i A'),
            'check_in_time' => $currentTime,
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

        // ── Status: grace-period or total-hour based ──────────────────────
        $graceTime = '09:45:00';
        if ($firstSession->check_in <= $graceTime) {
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

