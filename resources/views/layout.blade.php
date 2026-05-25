<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LinkShort')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --white:     #ffffff;
            --bg:        #f8f7f4;
            --bg2:       #f0ede8;
            --border:    #e8e4de;
            --border2:   #d4cfc8;
            --accent:    #ff5c35;
            --accent2:   #ff7a58;
            --accent-bg: #fff3f0;
            --accent-border: #ffd0c5;
            --green:     #16a34a;
            --green-bg:  #f0fdf4;
            --green-border: #bbf7d0;
            --red:       #dc2626;
            --red-bg:    #fef2f2;
            --red-border:#fecaca;
            --text:      #1a1814;
            --text2:     #6b6560;
            --text3:     #b5b0aa;
            --shadow:    0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
            --shadow-lg: 0 4px 6px rgba(0,0,0,0.05), 0 12px 40px rgba(0,0,0,0.08);
            --mono:      'DM Mono', monospace;
            --radius:    14px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* NAV */
        nav {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text);
            font-weight: 800;
            font-size: 18px;
            letter-spacing: -0.5px;
        }

        .logo-mark {
            width: 32px;
            height: 32px;
            background: var(--accent);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            box-shadow: 0 2px 8px rgba(255,92,53,0.35);
        }

        .nav-pill {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text2);
        }

        /* CONTAINERS */
        .container {
            max-width: 620px;
            margin: 0 auto;
            padding: 56px 20px 80px;
        }

        .container-wide {
            max-width: 820px;
            margin: 0 auto;
            padding: 48px 20px 80px;
        }

        /* CARDS */
        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
        }

        /* TYPOGRAPHY */
        h1 {
            font-size: 38px;
            font-weight: 800;
            letter-spacing: -1.5px;
            line-height: 1.1;
            color: var(--text);
        }

        h2 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.2px;
        }

        .subtitle {
            color: var(--text2);
            font-size: 15px;
            line-height: 1.65;
        }

        /* FORM */
        .field { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text2);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 7px;
        }

        input[type="url"],
        input[type="datetime-local"] {
            width: 100%;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input[type="url"]:focus,
        input[type="datetime-local"]:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255,92,53,0.12);
        }

        input::placeholder { color: var(--text3); }

        /* BUTTON */
        .btn {
            width: 100%;
            background: var(--text);
            color: var(--white);
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 14px;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            letter-spacing: 0.2px;
            transition: all 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn:hover {
            background: #2d2a26;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }

        .btn:active { transform: scale(0.99) translateY(0); }

        .btn-accent {
            background: var(--accent);
            box-shadow: 0 4px 16px rgba(255,92,53,0.3);
        }

        .btn-accent:hover {
            background: #e8431e;
            box-shadow: 0 8px 24px rgba(255,92,53,0.35);
        }

        /* ALERTS */
        .alert-success {
            background: var(--green-bg);
            border: 1.5px solid var(--green-border);
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 20px;
        }

        .alert-success .tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 700;
            color: var(--green);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 10px;
        }

        .short-url-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .short-url {
            font-family: var(--mono);
            font-size: 15px;
            font-weight: 500;
            color: var(--text);
            text-decoration: none;
        }

        .short-url:hover { color: var(--accent); }

        .copy-btn {
            background: var(--white);
            border: 1.5px solid var(--border2);
            border-radius: 7px;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text2);
            cursor: pointer;
            transition: all 0.15s;
        }

        .copy-btn:hover { border-color: var(--accent); color: var(--accent); }

        .alert-success .footer-row {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .alert-success .footer-row span {
            font-size: 12px;
            color: var(--text3);
            font-weight: 500;
        }

        .alert-success .footer-row a {
            font-size: 12px;
            font-weight: 700;
            color: var(--green);
            text-decoration: none;
        }

        .alert-success .footer-row a:hover { text-decoration: underline; }

        .alert-error {
            background: var(--red-bg);
            border: 1.5px solid var(--red-border);
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 13px;
            color: var(--red);
            margin-bottom: 20px;
        }

        .alert-error div { margin-bottom: 3px; }
        .alert-error div:last-child { margin-bottom: 0; }

        /* STAT GRID */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }

        .stat-box {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 16px;
            text-align: center;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1;
            margin-bottom: 6px;
            color: var(--text);
        }

        .stat-value.orange { color: var(--accent); }

        .stat-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--text3);
        }

        /* URL BOX */
        .url-box {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 11px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .url-box .lbl {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--text3);
            white-space: nowrap;
        }

        .url-box a {
            font-size: 13px;
            color: var(--accent);
            text-decoration: none;
            word-break: break-all;
            font-weight: 500;
        }

        /* CHART */
        .chart-outer {
            display: flex;
            align-items: flex-end;
            gap: 4px;
            height: 130px;
            padding-bottom: 30px;
            border-bottom: 1.5px solid var(--border);
        }

        .bar-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            height: 100%;
            position: relative;
        }

        .bar {
            width: 100%;
            border-radius: 5px 5px 0 0;
            min-height: 3px;
            background: var(--accent);
        }

        .bar.empty { background: var(--bg2); }

        .bar-num {
            position: absolute;
            top: -18px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 10px;
            font-weight: 700;
            color: var(--accent);
            white-space: nowrap;
        }

        .bar-lbl {
            position: absolute;
            bottom: -26px;
            left: 50%;
            font-size: 9px;
            font-weight: 500;
            color: var(--text3);
            white-space: nowrap;
            transform: rotate(-40deg) translateX(-50%);
            transform-origin: top left;
        }

        .chart-note {
            text-align: center;
            font-size: 11px;
            color: var(--text3);
            margin-top: 36px;
            font-weight: 500;
        }

        /* TABLE */
        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; font-size: 12px; }

        thead tr { border-bottom: 1.5px solid var(--border); }

        thead th {
            padding: 8px 14px;
            text-align: left;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--text3);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.1s;
        }

        tbody tr:hover { background: var(--bg); }
        tbody tr:last-child { border-bottom: none; }

        tbody td {
            padding: 10px 14px;
            color: var(--text2);
            vertical-align: middle;
        }

        td.mono { font-family: var(--mono); font-size: 11px; color: var(--text); }
        td.link a { color: var(--accent); text-decoration: none; font-weight: 600; }

        .empty-state {
            text-align: center;
            padding: 40px 0;
            color: var(--text3);
            font-size: 13px;
        }

        /* BADGE */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-green { background: var(--green-bg); color: var(--green); border: 1px solid var(--green-border); }
        .badge-red   { background: var(--red-bg); color: var(--red); border: 1px solid var(--red-border); }
        .badge-orange{ background: var(--accent-bg); color: var(--accent); border: 1px solid var(--accent-border); }

        /* DIVIDER */
        hr { border: none; border-top: 1px solid var(--border); margin: 20px 0; }

        /* FOOTER */
        footer {
            text-align: center;
            font-size: 12px;
            font-weight: 500;
            color: var(--text3);
            padding: 24px 0 40px;
            border-top: 1px solid var(--border);
        }

        @media (max-width: 600px) {
            nav { padding: 0 16px; }
            .container, .container-wide { padding: 32px 16px 60px; }
            .card { padding: 20px; }
            h1 { font-size: 28px; }
            .stat-grid { grid-template-columns: repeat(3,1fr); gap:8px; }
            .stat-value { font-size: 20px; }
        }
    </style>
</head>
<body>

<nav>
    <a href="/" class="logo">
        <div class="logo-mark">⚡</div>
        LinkShort
    </a>
    <span class="nav-pill">Free Tool</span>
</nav>

@yield('content')

<footer>
    &copy; {{ date('Y') }} LinkShort &mdash; Fast &amp; Reliable URL Shortener
</footer>

<script>
function copyToClipboard(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.textContent;
        btn.textContent = '✓ Copied';
        btn.style.color = '#16a34a';
        btn.style.borderColor = '#bbf7d0';
        setTimeout(() => {
            btn.textContent = orig;
            btn.style.color = '';
            btn.style.borderColor = '';
        }, 2000);
    });
}
</script>
</body>
</html>