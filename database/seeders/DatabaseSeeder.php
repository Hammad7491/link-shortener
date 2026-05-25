<?php

namespace Database\Seeders;

use App\Models\ClickLog;
use App\Models\Link;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            [
                'original_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'short_code'   => 'yt1234',
                'click_count'  => 0,
                'expires_at'   => null,
            ],
            [
                'original_url' => 'https://github.com/laravel/laravel',
                'short_code'   => 'gh5678',
                'click_count'  => 0,
                'expires_at'   => Carbon::now()->addDays(30),
            ],
            [
                'original_url' => 'https://laravel.com/docs/10.x',
                'short_code'   => 'lv9012',
                'click_count'  => 0,
                'expires_at'   => Carbon::now()->addDays(7),
            ],
            [
                'original_url' => 'https://tailwindcss.com/docs/installation',
                'short_code'   => 'tw3456',
                'click_count'  => 0,
                'expires_at'   => Carbon::now()->subDays(2), // already expired
            ],
            [
                'original_url' => 'https://stackoverflow.com/questions/tagged/laravel',
                'short_code'   => 'so7890',
                'click_count'  => 0,
                'expires_at'   => null,
            ],
        ];

        foreach ($links as $linkData) {
            $link = Link::create($linkData);

            // Add ~10 click logs per link = ~50 total
            for ($i = 0; $i < 10; $i++) {
                $clickedAt = Carbon::now()->subDays(rand(0, 13))->subHours(rand(0, 23));

                ClickLog::create([
                    'link_id'    => $link->id,
                    'ip_address' => '192.168.1.' . rand(1, 255),
                    'user_agent' => collect([
                        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0',
                        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Safari/537.36',
                        'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0) Mobile Safari/604.1',
                        'Mozilla/5.0 (Linux; Android 13) AppleWebKit/537.36 Chrome/120.0',
                    ])->random(),
                    'referer'    => collect([
                        'https://google.com',
                        'https://twitter.com',
                        'https://facebook.com',
                        null,
                    ])->random(),
                    'clicked_at' => $clickedAt,
                ]);

                // Update click count
                $link->increment('click_count');
            }
        }
    }
}