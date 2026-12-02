<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ログアウトすると認証状態が解除される
     */
    public function test_user_can_logout(): void
    {
        $user = User::factory()->create([
            'admin_status' => false,
        ]);

        $this->actingAs($user);

        $this->assertAuthenticated();

        $this->post('/logout');

        $this->assertGuest();
    }

    /**
     * ログアウト後にログイン画面へ遷移する
     */
    public function test_user_is_redirected_to_login_after_logout(): void
    {
        $user = User::factory()->create([
            'admin_status' => false,
        ]);

        $response = $this->actingAs($user)
            ->post('/logout');

        $response->assertRedirect('/login');
    }

    /**
     * ログアウト後は勤怠打刻画面にアクセスできない
     */
    public function test_user_cannot_access_attendance_after_logout(): void
    {
        $user = User::factory()->create([
            'admin_status' => false,
        ]);

        $this->actingAs($user)
            ->post('/logout');

        $this->assertGuest();

        $response = $this->get('/attendance');

        $response->assertRedirect('/login');
    }
}
