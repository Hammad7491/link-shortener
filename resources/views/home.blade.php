@extends('layout')
@section('title', 'LinkShort — Shorten Any URL')
@section('content')
<div class="container">

    {{-- HERO --}}
    <div style="text-align:center; padding:12px 0 36px;">
        <div style="display:inline-flex; align-items:center; gap:6px; background:var(--accent-bg); border:1px solid var(--accent-border); border-radius:20px; padding:5px 14px; font-size:11px; font-weight:700; color:var(--accent); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:22px;">
            ⚡ Free URL Shortener
        </div>
        <h1 style="margin-bottom:14px;">
            Short links,<br>
            <span style="color:var(--accent);">big results.</span>
        </h1>
        <p class="subtitle" style="max-width:380px; margin:0 auto;">
            Turn any long URL into a clean, trackable short link in seconds.
        </p>
    </div>

    {{-- SUCCESS --}}
    @isset($shortUrl)
    <div class="alert-success">
        <div class="tag">✓ Link Created</div>
        <div class="short-url-row">
            <a href="{{ $shortUrl }}" target="_blank" class="short-url">{{ $shortUrl }}</a>
            <button class="copy-btn" onclick="copyToClipboard('{{ $shortUrl }}', this)">Copy</button>
        </div>
        <div class="footer-row">
            @if($link->expires_at)
                <span>⏰ Expires {{ $link->expires_at->format('M d, Y · h:i A') }}</span>
            @else
                <span>∞ Never expires</span>
            @endif
            <a href="{{ route('stats.show', $link->short_code) }}">View Analytics →</a>
        </div>
    </div>
    @endisset

    {{-- ERRORS --}}
    @if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <div>⚠ {{ $error }}</div>
        @endforeach
    </div>
    @endif

    {{-- FORM --}}
    <div class="card">
        <form method="POST" action="{{ route('links.store') }}">
            @csrf

            <div class="field">
                <label for="original_url">Destination URL</label>
                <input
                    type="url"
                    id="original_url"
                    name="original_url"
                    placeholder="https://example.com/your-very-long-link-here"
                    value="{{ old('original_url') }}"
                    required
                    autofocus
                />
            </div>

            <div class="field">
                <label for="expires_at">
                    Expiration Date
                    <span style="font-weight:400; text-transform:none; letter-spacing:0; font-size:11px; color:var(--text3);">(optional)</span>
                </label>
                <input
                    type="datetime-local"
                    id="expires_at"
                    name="expires_at"
                    value="{{ old('expires_at') }}"
                />
            </div>

            <button type="submit" class="btn btn-accent">
                <span>⚡</span>
                <span>Generate Short Link</span>
            </button>
        </form>
    </div>

    {{-- FEATURES --}}
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-top:4px;">
        <div style="background:var(--white); border:1px solid var(--border); border-radius:12px; padding:16px 12px; text-align:center;">
            <div style="font-size:20px; margin-bottom:8px;">🔗</div>
            <div style="font-size:12px; font-weight:700; color:var(--text); margin-bottom:3px;">6-char codes</div>
            <div style="font-size:11px; color:var(--text3); line-height:1.4;">Unique &amp; collision-safe</div>
        </div>
        <div style="background:var(--white); border:1px solid var(--border); border-radius:12px; padding:16px 12px; text-align:center;">
            <div style="font-size:20px; margin-bottom:8px;">📊</div>
            <div style="font-size:12px; font-weight:700; color:var(--text); margin-bottom:3px;">Analytics</div>
            <div style="font-size:11px; color:var(--text3); line-height:1.4;">Track every click</div>
        </div>
        <div style="background:var(--white); border:1px solid var(--border); border-radius:12px; padding:16px 12px; text-align:center;">
            <div style="font-size:20px; margin-bottom:8px;">⏰</div>
            <div style="font-size:12px; font-weight:700; color:var(--text); margin-bottom:3px;">Expiry dates</div>
            <div style="font-size:11px; color:var(--text3); line-height:1.4;">Auto-expire links</div>
        </div>
    </div>

</div>
@endsection