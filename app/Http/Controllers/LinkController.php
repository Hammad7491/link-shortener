<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function store(Request $request)
    {
        $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
            'expires_at'   => ['nullable', 'date', 'after:now'],
        ]);

        // Generate unique short code
        do {
            $shortCode = Str::random(6);
        } while (Link::where('short_code', $shortCode)->exists());

        $link = Link::create([
            'original_url' => $request->original_url,
            'short_code'   => $shortCode,
            'expires_at'   => $request->expires_at,
        ]);

        $shortUrl = url('/' . $link->short_code);

        return view('home', compact('shortUrl', 'link'));
    }
}