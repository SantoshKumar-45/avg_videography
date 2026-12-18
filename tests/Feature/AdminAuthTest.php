<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_admin_can_register_when_no_users_exist(): void
    {
        $this->get(route('admin.login'))
            ->assertStatus(200)
            ->assertSee('Create Admin Account');

        $this->get(route('admin.register'))
            ->assertStatus(200)
            ->assertSee('Create First Admin Account');

        $response = $this->post(route('admin.register.submit'), [
            'name' => 'Anuj Admin',
            'email' => 'anuj@example.com',
            'phone' => '9304751825',
            'role' => 'Owner',
            'is_active' => 1,
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ]);

        $response->assertRedirect(route('admin.login'));
        $this->assertDatabaseHas('users', [
            'email' => 'anuj@example.com',
            'phone' => '9304751825',
            'role' => 'Owner',
            'is_active' => true,
        ]);
    }

    public function test_guest_cannot_register_once_admin_exists(): void
    {
        User::factory()->create();

        $this->get(route('admin.login'))
            ->assertStatus(200)
            ->assertDontSee('Create Admin Account');

        $this->get(route('admin.register'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');

        $this->post(route('admin.register.submit'), [
            'name' => 'Intruder',
            'email' => 'intruder@example.com',
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ])->assertRedirect(route('admin.login'));

        $this->assertDatabaseMissing('users', ['email' => 'intruder@example.com']);
    }

    public function test_logged_in_admin_can_add_another_admin(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.register'))
            ->assertStatus(200)
            ->assertSee('Add New Studio Admin');

        $this->actingAs($admin)
            ->post(route('admin.register.submit'), [
                'name' => 'Studio Staff',
                'email' => 'staff@example.com',
                'phone' => '9572165092',
                'role' => 'Videographer',
                'is_active' => 1,
                'password' => 'StrongPass@1',
                'password_confirmation' => 'StrongPass@1',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'staff@example.com',
            'phone' => '9572165092',
            'role' => 'Videographer',
            'is_active' => true,
        ]);
    }

    public function test_login_rate_limits_after_five_failed_attempts(): void
    {
        $admin = User::factory()->create([
            'email' => 'owner@example.com',
            'password' => bcrypt('StrongPass@1'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.submit'), [
                'email' => $admin->email,
                'password' => 'WrongPass@1',
            ])->assertSessionHas('error');
        }

        $response = $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'WrongPass@1',
        ]);

        $response->assertSessionHas('error');
        $this->assertStringContainsString('Too many login attempts', session('error'));
    }

    public function test_dashboard_displays_payment_summary_and_upcoming_seven_days(): void
    {
        $admin = User::factory()->create();

        Booking::create([
            'booking_code' => 'AVG-DASH-001',
            'booking_source' => Booking::SOURCE_OFFLINE,
            'client_name' => 'Soon Client',
            'client_phone' => '9876543210',
            'event_type' => 'Wedding',
            'package_name' => 'Gold Cinematic',
            'event_date' => now()->addDays(3)->toDateString(),
            'location_type' => 'Ranchi',
            'location' => 'Nagri',
            'total_amount' => 35000,
            'advance_amount' => 15000,
            'payment_mode' => Booking::PAYMENT_UPI,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('35,000')
            ->assertSee('15,000')
            ->assertSee('20,000')
            ->assertSee('Soon Client');
    }

    public function test_staff_can_login_with_phone_and_inactive_user_is_blocked(): void
    {
        $owner = User::factory()->create([
            'email' => 'owner2@example.com',
            'phone' => '9000011111',
            'role' => 'Owner',
            'is_active' => true,
            'password' => bcrypt('StrongPass@1'),
        ]);

        $editor = User::factory()->create([
            'email' => 'editor@example.com',
            'phone' => '9888877777',
            'role' => 'Editor',
            'is_active' => true,
            'password' => bcrypt('StrongPass@1'),
        ]);

        // Active staff can login using phone number
        $this->post(route('admin.login.submit'), [
            'login' => '9888877777',
            'password' => 'StrongPass@1',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($editor);
        $this->post(route('admin.logout'));

        // Owner deactivates editor
        $this->actingAs($owner)
            ->patch(route('admin.users.toggle-status', $editor))
            ->assertSessionHas('success');

        $this->assertFalse($editor->fresh()->is_active);
        $this->post(route('admin.logout'));

        // Inactive editor is blocked from logging in
        $this->post(route('admin.login.submit'), [
            'login' => '9888877777',
            'password' => 'StrongPass@1',
        ])->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_register_and_login_require_strict_ten_digit_phone(): void
    {
        // Invalid 9-digit phone on register
        $this->post(route('admin.register.submit'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '987654321',
            'role' => 'Owner',
            'is_active' => 1,
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ])->assertSessionHasErrors('phone');

        // Invalid non-numeric 10 chars on register
        $this->post(route('admin.register.submit'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '98765abcde',
            'role' => 'Owner',
            'is_active' => 1,
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ])->assertSessionHasErrors('phone');

        // Invalid login identifier (neither valid email nor 10-digit phone)
        $this->post(route('admin.login.submit'), [
            'login' => '12345',
            'password' => 'StrongPass@1',
        ])->assertSessionHasErrors('login');
    }

    public function test_admin_is_auto_logged_out_after_inactivity_timeout(): void
    {
        $admin = User::factory()->create([
            'phone' => '9811122233',
            'role' => 'Owner',
            'is_active' => true,
        ]);

        // Active session + keep-alive works
        $this->actingAs($admin)
            ->withSession(['admin_last_activity' => now()->timestamp])
            ->postJson(route('admin.keep-alive'))
            ->assertOk()
            ->assertJson(['ok' => true]);

        // Expired inactivity (older than configured timeout) forces logout
        $expiredAt = now()->subMinutes((int) config('session.idle_timeout_minutes', 15) + 1)->timestamp;

        $response = $this->actingAs($admin)
            ->withSession(['admin_last_activity' => $expiredAt])
            ->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_timeout_logout_endpoint_redirects_to_admin_login(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.logout'), [
            'reason' => 'timeout',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }
}
