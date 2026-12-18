<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_booking_page_loads(): void
    {
        $response = $this->get(route('booking.create'));

        $response->assertStatus(200);
        $response->assertSee('Online Shoot Booking');
        $response->assertSee('Availability Calendar');
    }

    public function test_client_can_submit_booking_request(): void
    {
        $date = now()->addDays(10)->toDateString();

        $response = $this->post(route('booking.store'), [
            'client_name' => 'Aarav Sharma',
            'client_email' => 'aarav@example.com',
            'client_phone' => '9876543210',
            'event_type' => 'Wedding',
            'package_name' => 'Gold Cinematic',
            'event_date' => $date,
            'location_type' => 'Ranchi',
            'location' => 'Nagri, Ranchi',
            'payment_mode' => Booking::PAYMENT_UPI,
            'advance_amount' => 10000,
            'upi_reference' => '432198765432',
            'notes' => 'Need drone coverage too.',
        ]);

        $response->assertRedirect(route('booking.create'));
        $response->assertSessionHas('booking_success');

        $this->assertDatabaseHas('bookings', [
            'client_name' => 'Aarav Sharma',
            'event_type' => 'Wedding',
            'package_name' => 'Gold Cinematic',
            'location_type' => 'Ranchi',
            'location' => 'Nagri, Ranchi',
            'total_amount' => 35000,
            'advance_amount' => 10000,
            'payment_mode' => Booking::PAYMENT_UPI,
            'upi_reference' => '432198765432',
            'status' => Booking::STATUS_PENDING,
        ]);
    }

    public function test_availability_endpoint_returns_booked_and_pending_dates(): void
    {
        $confirmedDate = now()->addDays(5)->startOfDay();
        $pendingDate = now()->addDays(7)->startOfDay();

        Booking::create([
            'booking_code' => 'AVG-TEST-0001',
            'client_name' => 'Booked Client',
            'client_email' => 'booked@example.com',
            'client_phone' => '9999999999',
            'event_type' => 'Wedding',
            'package_name' => 'Royal Wedding + Drone',
            'event_date' => $confirmedDate->toDateString(),
            'location_type' => 'Ranchi',
            'location' => 'Ranchi Club',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        Booking::create([
            'booking_code' => 'AVG-TEST-0002',
            'client_name' => 'Pending Client',
            'client_email' => 'pending@example.com',
            'client_phone' => '8888888888',
            'event_type' => 'Birthday',
            'package_name' => 'Silver Essential',
            'event_date' => $pendingDate->toDateString(),
            'location_type' => 'Outstation',
            'location' => 'Jamshedpur',
            'status' => Booking::STATUS_PENDING,
        ]);

        $response = $this->getJson(route('booking.availability', [
            'month' => $confirmedDate->month,
            'year' => $confirmedDate->year,
        ]));

        $response->assertOk();
        $response->assertJsonFragment([
            'booked_dates' => [$confirmedDate->toDateString()],
        ]);
    }

    public function test_cannot_book_already_confirmed_date(): void
    {
        $date = now()->addDays(12)->toDateString();

        Booking::create([
            'booking_code' => 'AVG-TEST-0003',
            'client_name' => 'Confirmed Client',
            'client_email' => 'confirmed@example.com',
            'client_phone' => '9999988888',
            'event_type' => 'Wedding',
            'package_name' => 'Gold Cinematic',
            'event_date' => $date,
            'location_type' => 'Ranchi',
            'location' => 'Morabadi',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $response = $this->from(route('booking.create'))->post(route('booking.store'), [
            'client_name' => 'Second Client',
            'client_email' => 'second@example.com',
            'client_phone' => '9123456789',
            'event_type' => 'Engagement',
            'package_name' => 'Silver Essential',
            'event_date' => $date,
            'location_type' => 'Outstation',
            'location' => 'Hazaribagh',
            'payment_mode' => Booking::PAYMENT_CASH,
        ]);

        $response->assertRedirect(route('booking.create'));
        $response->assertSessionHasErrors('event_date');
        $this->assertEquals(1, Booking::whereDate('event_date', $date)->count());
    }

    public function test_cannot_book_past_date(): void
    {
        $yesterday = now()->subDay()->toDateString();

        $response = $this->post(route('booking.store'), [
            'client_name' => 'Past Client',
            'client_email' => 'past@example.com',
            'client_phone' => '9123456789',
            'event_type' => 'Birthday',
            'package_name' => 'Silver Essential',
            'event_date' => $yesterday,
            'location_type' => 'Ranchi',
            'location' => 'Lalpur',
            'payment_mode' => Booking::PAYMENT_CASH,
        ]);

        $response->assertSessionHasErrors('event_date');
        $this->assertEquals(0, Booking::count());
    }

    public function test_guest_redirected_to_admin_login_for_admin_bookings(): void
    {
        $response = $this->get(route('admin.bookings.index'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_manage_bookings_and_prevent_double_confirmation(): void
    {
        $admin = User::factory()->create();
        $date = now()->addDays(15)->toDateString();

        $first = Booking::create([
            'booking_code' => 'AVG-TEST-1001',
            'client_name' => 'First Client',
            'client_email' => 'first@example.com',
            'client_phone' => '9000000001',
            'event_type' => 'Wedding',
            'package_name' => 'Gold Cinematic',
            'event_date' => $date,
            'location_type' => 'Ranchi',
            'location' => 'Kanke Road',
            'status' => Booking::STATUS_PENDING,
        ]);

        $second = Booking::create([
            'booking_code' => 'AVG-TEST-1002',
            'client_name' => 'Second Client',
            'client_email' => 'second@example.com',
            'client_phone' => '9000000002',
            'event_type' => 'Engagement',
            'package_name' => 'Silver Essential',
            'event_date' => $date,
            'location_type' => 'Outstation',
            'location' => 'Dhanbad',
            'status' => Booking::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertStatus(200)
            ->assertSee('AVG-TEST-1001');

        // Confirm first booking
        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $first), ['status' => Booking::STATUS_CONFIRMED])
            ->assertSessionHas('success');

        $this->assertEquals(Booking::STATUS_CONFIRMED, $first->fresh()->status);

        // Attempting to confirm second booking on the same date should be blocked
        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $second), ['status' => Booking::STATUS_CONFIRMED])
            ->assertSessionHas('error');

        $this->assertEquals(Booking::STATUS_PENDING, $second->fresh()->status);

        // Dashboard shows live stats
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('AVG-TEST-1001');

        // Delete second booking
        $this->actingAs($admin)
            ->delete(route('admin.bookings.destroy', $second))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('bookings', ['id' => $second->id]);
    }

    public function test_admin_can_create_offline_booking_and_block_online_clash(): void
    {
        $admin = User::factory()->create();
        $date = now()->addDays(20)->toDateString();

        $response = $this->actingAs($admin)->post(route('admin.bookings.store'), [
            'client_name' => 'Walk-in Client',
            'client_phone' => '9876501234',
            'client_email' => '',
            'event_type' => 'Wedding',
            'package_name' => 'Royal Wedding + Drone',
            'event_date' => $date,
            'location_type' => 'Ranchi',
            'location' => 'Nagri Studio Walk-in',
            'status' => Booking::STATUS_CONFIRMED,
            'total_amount' => 65000,
            'advance_amount' => 20000,
            'payment_mode' => Booking::PAYMENT_CASH,
            'upi_reference' => 'SHOULD_BE_IGNORED',
            'notes' => 'Advance received in cash.',
        ]);

        $response->assertRedirect(route('admin.bookings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'client_name' => 'Walk-in Client',
            'booking_source' => Booking::SOURCE_OFFLINE,
            'status' => Booking::STATUS_CONFIRMED,
            'total_amount' => 65000,
            'advance_amount' => 20000,
            'payment_mode' => Booking::PAYMENT_CASH,
            'upi_reference' => null,
        ]);

        // Public online booking on the same date must be blocked
        $clashResponse = $this->from(route('booking.create'))->post(route('booking.store'), [
            'client_name' => 'Online Client',
            'client_email' => 'online@example.com',
            'client_phone' => '9111122222',
            'event_type' => 'Engagement',
            'package_name' => 'Gold Cinematic',
            'event_date' => $date,
            'location_type' => 'Ranchi',
            'location' => 'Doranda',
            'payment_mode' => Booking::PAYMENT_UPI,
        ]);

        $clashResponse->assertRedirect(route('booking.create'));
        $clashResponse->assertSessionHasErrors('event_date');

        // Admin source filter works for offline vs online
        $this->actingAs($admin)
            ->get(route('admin.bookings.index', ['source' => 'offline']))
            ->assertStatus(200)
            ->assertSee('Walk-in Client');
    }

    public function test_online_and_offline_bookings_require_ten_digit_phone(): void
    {
        $date = now()->addDays(22)->toDateString();

        // 11-digit phone rejected on public booking
        $this->post(route('booking.store'), [
            'client_name' => 'Test Client',
            'client_email' => 'test@example.com',
            'client_phone' => '98765432101',
            'event_type' => 'Wedding',
            'package_name' => 'Gold Cinematic',
            'event_date' => $date,
            'location_type' => 'Ranchi',
            'location' => 'Ranchi',
            'payment_mode' => Booking::PAYMENT_UPI,
        ])->assertSessionHasErrors('client_phone');

        // 9-digit phone rejected on offline booking
        $admin = User::factory()->create();
        $this->actingAs($admin)->post(route('admin.bookings.store'), [
            'client_name' => 'Walk-in Test',
            'client_phone' => '987654321',
            'event_type' => 'Wedding',
            'package_name' => 'Gold Cinematic',
            'event_date' => $date,
            'location_type' => 'Ranchi',
            'location' => 'Ranchi',
            'status' => Booking::STATUS_CONFIRMED,
            'payment_mode' => Booking::PAYMENT_CASH,
        ])->assertSessionHasErrors('client_phone');
    }

    public function test_online_booking_rejects_advance_greater_than_package_price(): void
    {
        $date = now()->addDays(24)->toDateString();

        $this->post(route('booking.store'), [
            'client_name' => 'Overpay Client',
            'client_email' => 'overpay@example.com',
            'client_phone' => '9876543210',
            'event_type' => 'Birthday',
            'package_name' => 'Silver Essential',
            'event_date' => $date,
            'location_type' => 'Ranchi',
            'location' => 'Ranchi',
            'payment_mode' => Booking::PAYMENT_UPI,
            'advance_amount' => 20000,
        ])->assertSessionHasErrors('advance_amount');
    }
}
