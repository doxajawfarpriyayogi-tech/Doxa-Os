<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffActivityLog;
use App\Models\StaffAttendance;
use App\Models\User;
use App\Repositories\StaffRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StaffAttendanceController extends Controller
{
    public function __construct(protected StaffRepository $staffRepository) {}

    public function index(Request $request)
    {
        $selectedDate = $request->get('date', Carbon::today()->toDateString());
        $attendances = StaffAttendance::with(['user.staffProfile'])
            ->whereDate('date', $selectedDate)
            ->paginate(10)
            ->withQueryString();

        $activeStaff = User::where('last_heartbeat_at', '>=', now()->subMinutes(3))->get();
        $recentPings = StaffActivityLog::with('user')->latest('ping_time')->take(20)->get();

        return view('admin.staff.attendance', compact('attendances', 'selectedDate', 'activeStaff', 'recentPings'));
    }
}
