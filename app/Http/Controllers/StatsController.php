<?php

namespace App\Http\Controllers;

use App\Models\ClickLog;
use App\Models\Link;
use Illuminate\Support\Carbon;

class StatsController extends Controller
{
    public function show(string $shortCode)
    {
        $link = Link::where('short_code', $shortCode)->firstOrFail();

        // Last 14 days chart data
        $chartData = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $chartData[$date] = ClickLog::where('link_id', $link->id)
                ->whereDate('clicked_at', $date)
                ->count();
        }

        // 20 most recent logs
        $recentLogs = ClickLog::where('link_id', $link->id)
            ->orderBy('clicked_at', 'desc')
            ->limit(20)
            ->get();

        $maxClicks = max(array_values($chartData)) ?: 1;

        return view('stats', compact('link', 'chartData', 'maxClicks', 'recentLogs'));
    }
}