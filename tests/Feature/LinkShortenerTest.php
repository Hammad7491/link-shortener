<?php

namespace Tests\Feature;

use App\Models\ClickLog;
use App\Models\Link;
use App\Jobs\LogClickJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class LinkShortenerTest extends TestCase
{
    use RefreshDatabase;

    // ✅ Test 1 — Link Creation
    public function test_can_create_short_link(): void
    {
        $response = $this->post('/', [
            'original_url' => 'https://www.google.com',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('links', [
            'original_url' => 'https://www.google.com',
        ]);
        $this->assertDatabaseCount('links', 1);
    }

    // ✅ Test 2 — Duplicate Detection (always new code)
    public function test_duplicate_url_creates_new_short_code(): void
    {
        $this->post('/', ['original_url' => 'https://www.google.com']);
        $this->post('/', ['original_url' => 'https://www.google.com']);

        // Should have 2 separate records
        $this->assertDatabaseCount('links', 2);

        $codes = Link::pluck('short_code')->toArray();
        $this->assertCount(2, array_unique($codes));
    }

    // ✅ Test 3 — Redirect + Click Counting
    public function test_redirect_dispatches_job_and_redirects(): void
    {
        Queue::fake();

        $link = Link::create([
            'original_url' => 'https://www.github.com',
            'short_code'   => 'abc123',
            'expires_at'   => null,
        ]);

        $response = $this->get('/abc123');

        $response->assertRedirect('https://www.github.com');
        Queue::assertPushed(LogClickJob::class);
    }

    // ✅ Test 4 — Expired Link Handling
    public function test_expired_link_shows_expired_page(): void
    {
        $link = Link::create([
            'original_url' => 'https://www.example.com',
            'short_code'   => 'exp123',
            'expires_at'   => now()->subDay(), // expired yesterday
        ]);

        $response = $this->get('/exp123');

        $response->assertStatus(200);
        $response->assertSee('This Link Has Expired');
    }

    // ✅ Test 5 — Rate Limiting
    public function test_rate_limiter_blocks_after_10_requests(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/', [
                'original_url' => 'https://www.example' . $i . '.com',
            ]);
        }

        // 11th request should be throttled
        $response = $this->post('/', [
            'original_url' => 'https://www.example-extra.com',
        ]);

        $response->assertStatus(429);
    }

    // ✅ Test 6 — Stats Page Output
    public function test_stats_page_shows_correct_data(): void
    {
        $link = Link::create([
            'original_url' => 'https://www.laravel.com',
            'short_code'   => 'st1234',
            'click_count'  => 5,
            'expires_at'   => null,
        ]);

        ClickLog::create([
            'link_id'    => $link->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestAgent/1.0',
            'referer'    => 'https://google.com',
            'clicked_at' => now(),
        ]);

        $response = $this->get('/stats/st1234');

        $response->assertStatus(200);
        $response->assertSee('st1234');
        $response->assertSee('5');
        $response->assertSee('127.0.0.1');
    }
}