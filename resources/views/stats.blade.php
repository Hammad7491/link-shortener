@extends('layout')
@section('title', 'Analytics — ' . $link->short_code)
@section('content')
<div class="container-wide">

    {{-- HEADER --}}
    <div style="display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:16px; margin-bottom:24px;">
        <div>
            <a href="/" style="font-size:12px; font-weight:600; color:var(--text3); text-decoration:none; display:inline-flex; align-items:center; gap:4px; margin-bottom:10px;">
                ← Back
            </a>
            <h1 style="font-size:22px; letter-spacing:-0.5px; margin-bottom:4px;">Link Analytics</h1>
            <p class="subtitle" style="font-size:13px; margin:0;">Tracking data for your shortened link</p>
        </div>
        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            @if($link->isExpired())
                <span class="badge badge-red">● Expired</span>
            @else
                <span class="badge badge-green">● Active</span>
            @endif
            <code style="font-family:var(--mono); font-size:12px; background:var(--bg); border:1.5px solid var(--border); padding:5px 12px; border-radius:8px; color:var(--text); font-weight:500;">
                /{{ $link->short_code }}
            </code>
            <button class="copy-btn" onclick="copyToClipboard('{{ url('/'.$link->short_code) }}', this)">Copy Link</button>
        </div>
    </div>

    {{-- STATS --}}
    <div class="stat-grid">
        <div class="stat-box">
            <div class="stat-value orange">{{ number_format($link->click_count) }}</div>
            <div class="stat-label">Total Clicks</div>
        </div>
        <div class="stat-box">
            <div class="stat-value" style="font-size:17px; padding-top:4px;">
                {{ $link->created_at->format('M d, Y') }}
            </div>
            <div class="stat-label">Created</div>
        </div>
        <div class="stat-box">
            <div class="stat-value" style="font-size:17px; padding-top:4px;">
                {{ $link->expires_at ? $link->expires_at->format('M d, Y') : 'Never' }}
            </div>
            <div class="stat-label">Expires</div>
        </div>
    </div>

    {{-- URL --}}
    <div class="url-box">
        <span class="lbl">URL</span>
        <a href="{{ $link->original_url }}" target="_blank">{{ $link->original_url }}</a>
    </div>

    {{-- CHART --}}
    <div class="card">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px;">
            <h2>Clicks — Last 14 Days</h2>
            <span style="font-size:11px; font-weight:600; color:var(--text3); background:var(--bg); border:1px solid var(--border); padding:3px 10px; border-radius:6px;">
                {{ array_sum($chartData) }} total
            </span>
        </div>

        <div class="chart-outer">
            @foreach($chartData as $date => $count)
            <div class="bar-col">
                @if($count > 0)
                    <div class="bar-num">{{ $count }}</div>
                @endif
                <div class="{{ $count > 0 ? 'bar' : 'bar empty' }}" style="height:{{ $maxClicks > 0 ? max(3, round(($count/$maxClicks)*110)) : 3 }}px;"></div>
                <div class="bar-lbl">{{ \Carbon\Carbon::parse($date)->format('M d') }}</div>
            </div>
            @endforeach
        </div>
        <div class="chart-note">Each bar represents total clicks per day</div>
    </div>

    {{-- LOGS --}}
    <div class="card">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
            <h2>Recent Clicks</h2>
            <span style="font-size:11px; font-weight:600; color:var(--text3);">
                Showing {{ $recentLogs->count() }} most recent
            </span>
        </div>

        @if($recentLogs->isEmpty())
            <div class="empty-state">
                <div style="font-size:28px; margin-bottom:10px;">📭</div>
                No clicks yet. Share your link to start tracking!
            </div>
        @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>IP Address</th>
                        <th>Referer</th>
                        <th>User Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentLogs as $log)
                    <tr>
                        <td style="white-space:nowrap; font-size:11px; color:var(--text2); font-weight:500;">
                            {{ $log->clicked_at->format('M d · h:i A') }}
                        </td>
                        <td class="mono">{{ $log->ip_address ?? '—' }}</td>
                        <td class="link">
                            @if($log->referer)
                                <a href="{{ $log->referer }}" target="_blank">
                                    {{ parse_url($log->referer, PHP_URL_HOST) ?? $log->referer }}
                                </a>
                            @else
                                <span style="color:var(--text3); font-weight:500;">Direct</span>
                            @endif
                        </td>
                        <td style="color:var(--text3); font-size:11px; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ $log->user_agent ?? '—' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>
@endsection