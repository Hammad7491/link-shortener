<?php

namespace App\Http\Controllers;

use App\Models\ClickLog;
use App\Models\Link;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function redirect(Request $request, string $shortCode)
    {
        $link = Link::where('short_code', $shortCode)->firstOrFail();

        if ($link->isExpired()) {
            return view('expired');
        }

        // Direct DB write — fast enough for SQLite, no queue needed
        $link->increment('click_count');

        ClickLog::create([
            'link_id'    => $link->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referer'    => $request->headers->get('referer'),
            'clicked_at' => now(),
        ]);

        return redirect()->away($link->original_url, 302);
    }
}