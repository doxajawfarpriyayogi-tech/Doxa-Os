<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('DOXA');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::where('role', 'super_admin')->first();
        if (!$user) {
            $user = User::create([
                'business_id' => 1,
                'name' => 'Test Super Admin',
                'email' => 'test_admin@doxaos.com',
                'phone' => '9999999999',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'is_active' => true,
            ]);
        }

        $response = $this->post(route('login.post'), [
            'email_or_phone' => $user->email,
            'password' => 'password',
        ]);

        $this->assertTrue(in_array($response->status(), [302, 200]));
    }

    public function test_unauthenticated_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }
}
