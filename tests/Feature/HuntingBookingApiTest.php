<?php

namespace Tests\Feature;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HuntingBookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_booking(): void
    {
        $guide = Guide::factory()->create();

        $payload = [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->addDays(7)->format('Y-m-d'),
            'participants_count' => 3,
        ];

        $response = $this->postJson('/api/bookings', $payload);

        $response->assertStatus(201)
            ->assertJson(['message' => 'Booking created successfully.']);

        $this->assertDatabaseHas('hunting_bookings', [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
        ]);
    }

    public function test_cannot_create_booking_with_inactive_guide(): void
    {
        $guide = Guide::factory()->create(['is_active' => false]);

        $payload = [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->addDays(7)->format('Y-m-d'),
            'participants_count' => 3,
        ];

        $response = $this->postJson('/api/bookings', $payload);

        $response->assertStatus(422)
            ->assertJson(['message' => 'Selected guide is not active.']);
    }

    public function test_cannot_create_booking_when_guide_is_busy(): void
    {
        $guide = Guide::factory()->create();
        HuntingBooking::factory()->create([
            'guide_id' => $guide->id,
            'date' => $date = now()->addDays(7)->format('Y-m-d'),
        ]);

        $payload = [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => $date,
            'participants_count' => 3,
        ];

        $response = $this->postJson('/api/bookings', $payload);

        $response->assertStatus(422)
            ->assertJson(['message' => 'Selected guide is not available on this date.']);
    }

    public function test_cannot_create_booking_with_too_many_participants(): void
    {
        $guide = Guide::factory()->create();

        $payload = [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->addDays(7)->format('Y-m-d'),
            'participants_count' => 15,
        ];

        $response = $this->postJson('/api/bookings', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['participants_count']);
    }
}