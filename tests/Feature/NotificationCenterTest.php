<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationCenterTest extends TestCase
{
    public function test_user_can_access_notifications_center()
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found');
        }

        $notif = Notification::create([
            'user_id'    => $user->id,
            'type'       => 'TASK_ASSIGNED',
            'title'      => 'Test Task Assignment',
            'message'    => 'You have been assigned a task.',
            'action_url' => '/admin/tasks/approvals',
            'is_read'    => false,
        ]);

        $response = $this->actingAs($user)->get(route('admin.notifications.index'));
        $response->assertStatus(200);
        $response->assertSee('Notifications Center');
        $response->assertSee('Test Task Assignment');

        // Toggle read
        $toggleRes = $this->actingAs($user)->post(route('admin.notifications.toggleRead', $notif->id));
        $toggleRes->assertRedirect();
        $this->assertTrue($notif->fresh()->is_read);

        // Delete
        $delRes = $this->actingAs($user)->delete(route('admin.notifications.destroy', $notif->id));
        $delRes->assertRedirect();
        $this->assertNull(Notification::find($notif->id));
    }
}
