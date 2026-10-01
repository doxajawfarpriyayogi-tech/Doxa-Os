<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Attendance\HeartbeatPingDTO;
use App\Http\Controllers\Controller;
use App\Models\StaffAttendance;
use App\Services\Staff\IdleTimeTrackerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendanceApiController extends Controller
{
    public function __construct(protected IdleTimeTrackerService $idleService) {}

    public function today(Request $request): JsonResponse
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();

        $attendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        return response()->json([
            'status' => 'success',
            'attendance' => $attendance,
        ]);
    }

    public function heartbeat(Request $request): JsonResponse
    {
        $user = $request->user();
        $isActive = $request->boolean('is_active', true);
        $windowTitle = $request->input('window', 'Flutter App / Browser');

        $dto = new HeartbeatPingDTO(
            userId: $user->id,
            isActive: $isActive,
            windowTitle: $windowTitle,
            ipAddress: $request->ip()
        );

        $this->idleService->recordPing($dto);

        return response()->json(['status' => 'acknowledged', 'ping_time' => now()->toDateTimeString()]);
    }
}
