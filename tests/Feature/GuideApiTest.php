<?php

namespace Tests\Feature;

use App\Models\Guide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuideApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_active_guides(): void
    {
        Guide::factory()->create(['is_active' => true]);
        Guide::factory()->create(['is_active' => false]);

        $response = $this->getJson('/api/guides');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_can_filter_guides_by_min_experience(): void
    {
        Guide::factory()->create(['experience_years' => 2, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 5, 'is_active' => true]);

        $response = $this->getJson('/api/guides?min_experience=3');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.experience_years', 5);
    }
}