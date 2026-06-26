<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_contains_custom_logo_image(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('images/ikon.png', false);
    }

    public function test_layout_still_contains_synctask_text(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('SyncTask', false);
    }

    public function test_guest_can_access_landing_page(): void
    {
        $response = $this->get('/');

        // Landing page is public and accessible to guests
        $response->assertOk();
        $response->assertSee('SyncTasks', false);
    }
}
