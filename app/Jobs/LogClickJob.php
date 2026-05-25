<?php

namespace App\Jobs;

use App\Models\ClickLog;
use App\Models\Link;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogClickJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $linkId,
        public ?string $ipAddress,
        public ?string $userAgent,
        public ?string $referer,
    ) {}

    public function handle(): void
    {
        // Increment click count
        Link::where('id', $this->linkId)->increment('click_count');

        // Log the click
        ClickLog::create([
            'link_id'    => $this->linkId,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'referer'    => $this->referer,
            'clicked_at' => now(),
        ]);
    }
}