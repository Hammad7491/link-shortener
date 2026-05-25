@extends('layout')
@section('title', 'Link Expired — LinkShort')
@section('content')
<div class="container">
    <div style="min-height:72vh; display:flex; align-items:center; justify-content:center;">
        <div style="text-align:center; max-width:400px; width:100%;">

            <div style="width:72px; height:72px; background:var(--red-bg); border:1.5px solid var(--red-border); border-radius:18px; display:flex; align-items:center; justify-content:center; font-size:32px; margin:0 auto 24px;">
                ⏰
            </div>

            <span class="badge badge-red" style="margin-bottom:18px;">Link Expired</span>

            <h1 style="font-size:26px; margin:14px 0 12px;">
                This link has expired
            </h1>

            <p class="subtitle" style="font-size:14px; margin-bottom:32px; max-width:320px; margin-left:auto; margin-right:auto;">
                The short link you followed is no longer active. It was set to expire by its creator.
            </p>

            <div style="width:32px; height:3px; background:var(--accent); border-radius:2px; margin:0 auto 32px;"></div>

            <a href="{{ route('home') }}" style="display:inline-flex; align-items:center; gap:8px; background:var(--accent); color:#fff; padding:13px 28px; border-radius:10px; font-size:14px; font-weight:700; text-decoration:none; font-family:'Plus Jakarta Sans',sans-serif; box-shadow:0 4px 16px rgba(255,92,53,0.3); transition:all 0.15s;">
                ⚡ Create a New Short Link
            </a>

            <div style="margin-top:20px;">
                <a href="{{ route('home') }}" style="font-size:12px; color:var(--text3); font-weight:600; text-decoration:none;">
                    ← Back to Home
                </a>
            </div>

        </div>
    </div>
</div>
@endsection