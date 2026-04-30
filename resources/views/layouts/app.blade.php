<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dept. of Anomalies — @yield('title', 'Archive')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;700&family=Special+Elite&family=IM+Fell+English:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { display: flex; min-height: 100vh; background: #1a1410; font-family: 'Special Elite', serif; }

        /* ---- SIDEBAR ---- */
        .sidebar {
    width: 260px; min-width: 260px; background: #13110e;
    border-right: 1px solid #2e2419; display: flex;
    flex-direction: column; height: 100vh;
    position: fixed; top: 0; left: 0;
    overflow-y: auto;
}
       
        
        .sidebar-top { padding: 20px 20px 16px; border-bottom: 1px solid #2e2419; }
        .site-eyebrow { font-family: 'Special Elite', serif; font-size: 10px; color: #6b5a42; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; }
        .site-name { font-family: 'Cinzel', serif; font-size: 18px; font-weight: 700; color: #e8d5b0; line-height: 1.2; }
        .sidebar-rule { width: 100%; height: .5px; background: #2e2419; margin: 14px 0 10px; }
        .nav-section-label { font-family: 'Special Elite', serif; font-size: 9px; color: #4a3c28; letter-spacing: .16em; text-transform: uppercase; padding: 0 20px; margin-bottom: 8px; display: block; }
        .nav-item { display: flex; align-items: center; padding: 8px 20px; cursor: pointer; position: relative; transition: background .15s; gap: 10px; text-decoration: none; }
        .nav-item:hover { background: #1e1810; }
        .nav-item.active { background: #1e1810; }
        .nav-item.active::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: #8b1a1a; }
        .nav-item.active::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: .5px; background: #8b1a1a; opacity: .5; }
        .nav-icon { width: 16px; height: 16px; flex-shrink: 0; color: #8a7560; }
        .nav-item.active .nav-icon { color: #c8a96e; }
        .nav-item:hover .nav-icon { color: #a08860; }
        .nav-label { font-family: 'Special Elite', serif; font-size: 13px; color: #8a7560; flex: 1; letter-spacing: .04em; }
        .nav-item.active .nav-label { color: #c8a96e; }
        .nav-item:hover .nav-label { color: #a08860; }
        .nav-count { font-family: 'Special Elite', serif; font-size: 10px; color: #4a3c28; letter-spacing: .06em; }
        .nav-item.active .nav-count { color: #6b4a2a; }
        .sidebar-footer { margin-top: auto; padding: 14px 20px; border-top: 1px solid #2e2419; display: flex; align-items: center; gap: 10px; }
        .avatar { width: 32px; height: 32px; border-radius: 4px; background: #8b1a1a; display: flex; align-items: center; justify-content: center; font-family: 'Cinzel', serif; font-size: 11px; font-weight: 700; color: #e8d5b0; flex-shrink: 0; }
        .user-name { font-family: 'Special Elite', serif; font-size: 12px; color: #c8a96e; }
        .user-sub { font-family: 'Special Elite', serif; font-size: 10px; color: #6b5a42; margin-top: 2px; }

        /* ---- MAIN CANVAS ---- */
        .main-canvas {
            flex: 1; background: #c4ab87; position: relative; min-height: 100vh; margin-left: 260px; min-height: 100vh;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 24px, rgba(0,0,0,.03) 24px, rgba(0,0,0,.03) 25px),
                repeating-linear-gradient(90deg, transparent, transparent 24px, rgba(0,0,0,.02) 24px, rgba(0,0,0,.02) 25px);
        }
        .canvas-inner { padding: 28px 36px; }

        /* ---- TYPOGRAPHY ---- */
        .page-eyebrow { font-family: 'Special Elite', serif; font-size: 10px; color: #7a6040; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 8px; }
        .page-title { font-family: 'Cinzel', serif; font-size: 28px; font-weight: 700; color: #2a1f12; line-height: 1.1; }
        .page-subtitle { font-family: 'IM Fell English', serif; font-style: italic; font-size: 22px; color: #8b1a1a; line-height: 1.2; margin-top: 4px; }
        .canvas-divider { width: 100%; height: .5px; background: #8a7050; margin: 16px 0; opacity: .5; }
        .notice-block { border-left: 3px solid #4a3020; padding: 10px 16px; margin-bottom: 20px; background: rgba(0,0,0,.06); }
        .notice-text { font-family: 'Special Elite', serif; font-size: 11.5px; color: #4a3020; line-height: 1.7; }

        /* ---- STAMP ---- */
        .stamp { border: 2.5px solid #8b1a1a; padding: 4px 10px; transform: rotate(-4deg); display: inline-block; }
        .stamp-text { font-family: 'Special Elite', serif; font-size: 13px; color: #8b1a1a; letter-spacing: .12em; text-transform: uppercase; }
        .stamp.approved { border-color: #3a6020; }
        .stamp.approved .stamp-text { color: #3a6020; transform: rotate(3deg); }

        /* ---- STATUS BADGES ---- */
        .badge-available { display: inline-block; font-family: 'Special Elite', serif; font-size: 9px; letter-spacing: .1em; text-transform: uppercase; padding: 2px 8px; border: 1.5px solid #3a6020; color: #3a6020; }
        .badge-borrowed  { display: inline-block; font-family: 'Special Elite', serif; font-size: 9px; letter-spacing: .1em; text-transform: uppercase; padding: 2px 8px; border: 1.5px solid #8b1a1a; color: #8b1a1a; }
        .badge-overdue   { display: inline-block; font-family: 'Special Elite', serif; font-size: 9px; letter-spacing: .1em; text-transform: uppercase; padding: 2px 8px; border: 1.5px solid #5a2800; color: #5a2800; background: rgba(90,40,0,.08); }
        .badge-pending   { display: inline-block; font-family: 'Special Elite', serif; font-size: 9px; letter-spacing: .1em; text-transform: uppercase; padding: 2px 8px; border: 1.5px solid #7a6040; color: #7a6040; }

        /* ---- ITEM CARDS ---- */
        .item-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 8px; }
        .item-card { background: #b89d78; border: .5px solid #8a6a40; padding: 16px; position: relative; }
        .item-card:nth-child(3n+2) { transform: rotate(.4deg); }
        .item-card:nth-child(3n+3) { transform: rotate(-.3deg); }
        .polaroid { background: #e8dcc8; padding: 8px 8px 28px; margin-bottom: 10px; border: .5px solid #c8b090; position: relative; transform: rotate(-1.5deg); }
        .item-card:nth-child(even) .polaroid { transform: rotate(1.5deg); }
        .polaroid-img { width: 100%; height: 150px; background: #6a5a48; overflow: hidden; }
        .polaroid-img img { width: 100%; height: 100%; object-fit: cover; filter: sepia(.6) contrast(1.1); }
        .polaroid-label { position: absolute; bottom: 6px; left: 0; right: 0; text-align: center; font-family: 'Special Elite', serif; font-size: 9px; color: #4a3820; letter-spacing: .08em; text-transform: uppercase; }
        .item-name { font-family: 'Cinzel', serif; font-size: 12px; font-weight: 700; color: #2a1a08; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 2px; }
        .item-origin { font-family: 'Special Elite', serif; font-size: 9px; color: #6a5030; letter-spacing: .08em; text-transform: uppercase; margin-bottom: 8px; }
        .item-desc { font-family: 'IM Fell English', serif; font-size: 12px; color: #3a2810; line-height: 1.6; margin-bottom: 12px; }
        .item-stats { display: flex; gap: 10px; padding-top: 8px; border-top: .5px solid #8a6a40; margin-bottom: 10px; }
        .stat { text-align: center; flex: 1; }
        .stat-label { font-family: 'Special Elite', serif; font-size: 8px; color: #6a5030; letter-spacing: .08em; text-transform: uppercase; }
        .stat-val { font-family: 'Special Elite', serif; font-size: 11px; color: #2a1a08; }
        .stat-val.danger { color: #8b1a1a; }
        .card-stamp { position: absolute; top: 10px; right: 10px; transform: rotate(3deg); }

        /* ---- BUTTONS ---- */
        .btn-req { width: 100%; padding: 7px; background: #2a1a08; border: none; font-family: 'Special Elite', serif; font-size: 11px; color: #c8a96e; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; transition: background .15s; display: block; text-align: center; text-decoration: none; }
        .btn-req:hover { background: #3a2818; color: #e8d5b0; }
        .btn-req:disabled, .btn-req.disabled { opacity: .4; cursor: not-allowed; }
        .btn-ghost { padding: 6px 14px; background: transparent; border: 1px solid #4a3020; font-family: 'Special Elite', serif; font-size: 11px; color: #4a3020; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; transition: all .15s; text-decoration: none; display: inline-block; }
        .btn-ghost:hover { background: rgba(74,48,32,.1); }

        /* ---- FLASH MESSAGES ---- */
        .flash-success { font-family: 'Special Elite', serif; font-size: 12px; color: #3a6020; border: 1px solid #3a6020; padding: 8px 14px; margin-bottom: 16px; background: rgba(58,96,32,.06); }
        .flash-error { font-family: 'Special Elite', serif; font-size: 12px; color: #8b1a1a; border: 1px solid #8b1a1a; padding: 8px 14px; margin-bottom: 16px; background: rgba(139,26,26,.06); }

        /* ---- TABLES (admin) ---- */
        .archive-table { width: 100%; border-collapse: collapse; font-family: 'Special Elite', serif; font-size: 12px; }
        .archive-table th { text-align: left; font-size: 9px; letter-spacing: .12em; text-transform: uppercase; color: #6a5030; padding: 6px 10px; border-bottom: 1px solid #8a6a40; }
        .archive-table td { padding: 10px 10px; border-bottom: .5px solid rgba(138,106,64,.3); color: #2a1a08; vertical-align: top; }
        .archive-table tr:hover td { background: rgba(0,0,0,.04); }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-top">
        <div class="site-eyebrow">Site 63 — Manila Archive</div>
        <div class="site-name">DEPT. OF<br>ANOMALIES</div>
    </div>

    <nav style="padding: 14px 0 8px; flex: 1;">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 16 16" fill="none"><rect x="2" y="2" width="5" height="5" stroke="currentColor" stroke-width="1"/><rect x="9" y="2" width="5" height="5" stroke="currentColor" stroke-width="1"/><rect x="2" y="9" width="5" height="5" stroke="currentColor" stroke-width="1"/><rect x="9" y="9" width="5" height="5" stroke="currentColor" stroke-width="1"/></svg>
            <span class="nav-label">Operative Dashboard</span>
        </a>

        <div style="height: 10px"></div>
        <span class="nav-section-label">Requisition Index</span>

        @php
        $categories = [
            'Blades'        => '<path d="M3 13L8 3L13 13" stroke="currentColor" stroke-width="1" stroke-linecap="round"/><line x1="5" y1="10" x2="11" y2="10" stroke="currentColor" stroke-width="1"/>',
            'Projectiles'   => '<circle cx="8" cy="8" r="5" stroke="currentColor" stroke-width="1"/><line x1="8" y1="3" x2="8" y2="8" stroke="currentColor" stroke-width="1"/>',
            'Scrolls'       => '<rect x="2" y="3" width="12" height="10" rx="1" stroke="currentColor" stroke-width="1"/><line x1="5" y1="7" x2="11" y2="7" stroke="currentColor" stroke-width="1"/><line x1="5" y1="9" x2="9" y2="9" stroke="currentColor" stroke-width="1"/>',
            'Armor'         => '<path d="M8 2L14 6V10L8 14L2 10V6L8 2Z" stroke="currentColor" stroke-width="1"/>',
            'Trinkets'      => '<polygon points="8,2 10,6 14,6 11,9 12,13 8,11 4,13 5,9 2,6 6,6" stroke="currentColor" stroke-width="1" fill="none"/>',
            'Spirit Walkers'=> '<circle cx="8" cy="6" r="3" stroke="currentColor" stroke-width="1"/><path d="M3 14c0-2.8 2.2-5 5-5s5 2.2 5 5" stroke="currentColor" stroke-width="1"/>',
            'Grafts'        => '<path d="M4 12L8 4L12 12" stroke="currentColor" stroke-width="1"/><circle cx="8" cy="8" r="2" stroke="currentColor" stroke-width="1"/>',
            'Kakusa'        => '<circle cx="8" cy="8" r="5" stroke="currentColor" stroke-width="1"/><circle cx="8" cy="8" r="2" stroke="currentColor" stroke-width="1"/>',
        ];
        $counts = \App\Models\Item::selectRaw('category, count(*) as total')
            ->groupBy('category')->pluck('total', 'category');
        @endphp

        @foreach($categories as $cat => $icon)
        <a href="{{ route('items.index', ['category' => $cat]) }}"
           class="nav-item {{ request('category') === $cat ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 16 16" fill="none">{!! $icon !!}</svg>
            <span class="nav-label">{{ $cat }}</span>
            <span class="nav-count">[{{ str_pad($counts[$cat] ?? 0, 2, '0', STR_PAD_LEFT) }}]</span>
        </a>
        @endforeach

        @if(auth()->user()->is_admin)
        <div style="height: 10px"></div>
        <span class="nav-section-label">Administration</span>
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 16 16" fill="none"><path d="M8 2l2 4h4l-3 3 1 4-4-2-4 2 1-4-3-3h4z" stroke="currentColor" stroke-width="1" fill="none"/></svg>
            <span class="nav-label">Archivist Panel</span>
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        <div>
            <div class="user-name">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" style="background:none;border:none;cursor:pointer;padding:0">
                    <span class="user-sub">Sign out</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- MAIN CANVAS -->
<main class="main-canvas">
    <div class="canvas-inner">

        @if(session('success'))
            <div class="flash-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</main>

</body>
</html>