<?php

namespace Tests\Feature;

use App\Models\StaffAttendance;
use App\Models\User;
use App\Services\Staff\AttendanceService;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    public function test_attendance_service_punches_in_user(): void
    {
        $user = User::where('is_active', true)->whereNotIn('role', ['super_admin', 'client', 'digital_partner'])->first();
        $this->assertNotNull($user);

        $attendanceService = app(AttendanceService::class);
        $attendance = $attendanceService->punchIn($user, '127.0.0.1', 'PHPUnit Test Agent');

        $this->assertInstanceOf(StaffAttendance::class, $attendance);
        $this->assertEquals($user->id, $attendance->user_id);
        $this->assertEquals('PRESENT', $attendance->status);
    }

    public function test_interns_have_staff_profile_and_can_have_attendance(): void
    {
        $intern = User::where('role', 'like', '%intern%')->first();
        if ($intern) {
            $this->assertNotNull($intern->staffProfile, 'Intern must have a linked staffProfile record');
            $this->assertStringStartsWith('INT-', $intern->staffProfile->employee_code);

            $attendanceService = app(AttendanceService::class);
            $attendance = $attendanceService->punchIn($intern, '127.0.0.1', 'PHPUnit Test Agent');
            $this->assertEquals('PRESENT', $attendance->status);
        } else {
            $this->markTestSkipped('No intern found in database to test.');
        }
    }
}
