<?php

namespace Tests\Feature;

use App\Models\Conference;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConferencePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_conference_page_renders_seeded_conference(): void
    {
        $this->seed();

        $conference = Conference::query()->firstOrFail();

        $response = $this->get(route('client.conferences.show', $conference));

        $response->assertOk();
        $response->assertSee($conference->title);
    }
}
