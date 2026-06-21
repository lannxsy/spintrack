<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpinTrack</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">

    <style>
        /* ══ CSS Variables (Light / Dark) ══ */
        :root {
            --bg:          #F8F9FE;
            --sidebar-bg:  #ffffff;
            --card-bg:     #ffffff;
            --text:        #2D3748;
            --text-muted:  #A0AEC0;
            --border:      #E2E8F0;
            --primary:     #4A90E2;
            --nav-active-shadow: 0 20px 27px rgba(0,0,0,.05);
        }
        [data-theme="dark"] {
            --bg:          #0f172a;
            --sidebar-bg:  #1e293b;
            --card-bg:     #1e293b;
            --text:        #f1f5f9;
            --text-muted:  #64748b;
            --border:      #334155;
            --primary:     #60a5fa;
            --nav-active-shadow: 0 8px 24px rgba(0,0,0,.3);
        }

        * { transition: background-color .2s, color .2s, border-color .2s; }
        body {
            background: var(--bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0; overflow-x: hidden; color: var(--text);
        }

        /* ══ Sidebar ══ */
        .sidebar {
            width: 240px; height: 100vh; position: fixed;
            background: var(--sidebar-bg); padding: 20px 0;
            z-index: 1000; border-right: 1px solid var(--border);
        }
        .sidebar-brand {
            padding: 24px 0 28px; text-align: center;
        }
        .sidebar-brand h4 {
            font-weight: 800; color: var(--primary);
            font-style: italic; letter-spacing: 1px;
            font-size: 1.4rem; margin: 0;
        }
        .nav-link {
            color: var(--text-muted); font-weight: 600;
            padding: 11px 20px; margin: 3px 12px;
            border-radius: 12px; display: flex; align-items: center;
            transition: all .2s; text-decoration: none; font-size: .88rem;
        }
        .nav-link i {
            background: var(--bg); padding: 7px; border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,.06);
            margin-right: 12px; color: var(--primary); font-size: .9rem;
            transition: all .2s;
        }
        .nav-link:hover { color: var(--text); background: var(--bg); }
        .nav-link.active {
            background: var(--card-bg); color: var(--text);
            box-shadow: var(--nav-active-shadow);
        }
        .nav-link.active i { background: var(--primary); color: #fff; }

        /* ══ Main ══ */
        .main-content {
            margin-left: 240px; min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* ══ Topbar ══ */
        .navbar-top {
            padding: 16px 28px; display: flex;
            justify-content: space-between; align-items: center;
            background: var(--bg); border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 900;
        }
        .breadcrumb-page { font-size: .72rem; color: var(--text-muted); margin-bottom: 2px; }
        .breadcrumb-title { font-size: 1.05rem; font-weight: 800; color: var(--text); }

        .topbar-right { display: flex; align-items: center; gap: 8px; }

        /* Icon buttons */
        .icon-btn {
            width: 36px; height: 36px; border-radius: 10px;
            border: 1px solid var(--border); background: var(--card-bg);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--text-muted); font-size: .95rem;
            transition: all .15s; position: relative;
        }
        .icon-btn:hover { border-color: var(--primary); color: var(--primary); }

        /* Notif badge */
        .notif-badge {
            position: absolute; top: -4px; right: -4px;
            width: 16px; height: 16px; border-radius: 50%;
            background: #ef4444; color: #fff;
            font-size: .55rem; font-weight: 800;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid var(--bg);
        }

        /* Notif dropdown */
        .notif-dropdown {
            display: none; position: absolute; top: calc(100% + 10px); right: 0;
            width: 320px; background: var(--card-bg); border: 1px solid var(--border);
            border-radius: 16px; box-shadow: 0 12px 40px rgba(0,0,0,.12);
            z-index: 1100; overflow: hidden;
            animation: dd-pop .18s ease;
        }
        .notif-dropdown.open { display: block; }
        @keyframes dd-pop {
            from { opacity:0; transform:translateY(8px) scale(.97); }
            to   { opacity:1; transform:none; }
        }
        .notif-header {
            padding: 14px 16px 10px; font-size: .78rem; font-weight: 800;
            color: var(--text); border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .notif-clear {
            font-size: .68rem; color: var(--primary); cursor: pointer;
            font-weight: 700; border: none; background: none; font-family: inherit;
        }
        .notif-item {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 12px 16px; border-bottom: 1px solid var(--border);
            transition: background .1s; cursor: default;
        }
        .notif-item:last-child { border-bottom: none; }
        .notif-item:hover { background: var(--bg); }
        .notif-dot {
            width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: .8rem;
        }
        .notif-dot.done    { background: #d1fae5; color: #10b981; }
        .notif-dot.washing { background: #dbeafe; color: #3b82f6; }
        .notif-dot.drying  { background: #ffedd5; color: #f97316; }
        .notif-dot.waiting { background: #f1f5f9; color: #64748b; }
        .notif-text  { font-size: .8rem; font-weight: 600; color: var(--text); line-height: 1.4; }
        .notif-time  { font-size: .68rem; color: var(--text-muted); margin-top: 2px; }
        .notif-empty { padding: 24px; text-align: center; font-size: .82rem; color: var(--text-muted); }

        /* Avatar */
        .user-avatar-btn {
            width: 36px; height: 36px; border-radius: 10px;
            border: 1.5px solid var(--border); background: #ede9fe;
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem; font-weight: 800; color: #6d28d9;
            cursor: pointer; overflow: hidden; transition: border-color .15s;
        }
        .user-avatar-btn:hover { border-color: var(--primary); }
        .user-avatar-btn img { width: 100%; height: 100%; object-fit: cover; }

        /* Profile dropdown */
        .profile-dropdown {
            display: none; position: absolute; top: calc(100% + 10px); right: 0;
            width: 220px; background: var(--card-bg); border: 1px solid var(--border);
            border-radius: 16px; box-shadow: 0 12px 40px rgba(0,0,0,.12);
            z-index: 1100; overflow: hidden; animation: dd-pop .18s ease;
        }
        .profile-dropdown.open { display: block; }
        .profile-dd-header {
            padding: 14px 16px; border-bottom: 1px solid var(--border);
        }
        .profile-dd-name  { font-size: .88rem; font-weight: 800; color: var(--text); }
        .profile-dd-email { font-size: .72rem; color: var(--text-muted); }
        .profile-dd-item {
            display: flex; align-items: center; gap: 8px;
            padding: 10px 16px; font-size: .82rem; font-weight: 600;
            color: var(--text); text-decoration: none; transition: background .1s; cursor: pointer;
        }
        .profile-dd-item:hover { background: var(--bg); color: var(--text); }
        .profile-dd-item.danger { color: #ef4444; }
        .profile-dd-item.danger:hover { background: #fee2e2; }

        /* Content */
        .content-area { padding: 24px 28px; flex: 1; }

        /* Dark mode override for Bootstrap dropdowns */
        [data-theme="dark"] .dropdown-menu {
            background: var(--card-bg) !important;
            border-color: var(--border) !important;
        }
        [data-theme="dark"] .dropdown-item { color: var(--text) !important; }
        [data-theme="dark"] .dropdown-item:hover { background: var(--bg) !important; }
    </style>
</head>
<body>

@php
    $user        = Auth::user();
    $displayName = $user->name ?: $user->username ?: 'Admin';
    $photoUrl    = $user->photo ? asset('storage/' . $user->photo) : null;
    $initials    = strtoupper(mb_substr($displayName, 0, 2));

    // Breadcrumb dinamis
    $routeName   = request()->route()?->getName() ?? '';
    $pageTitle   = match(true) {
        str_contains($routeName, 'dashboard') => 'Dashboard',
        str_contains($routeName, 'users')     => 'Users',
        str_contains($routeName, 'reports')   => 'Reports',
        str_contains($routeName, 'settings')  => 'Settings',
        default                               => 'SpinTrack',
    };

    // Notifikasi: mesin ready + antrian waiting terlama
    $notifMesin  = \App\Models\Mesin::whereIn('status', ['ready','finished'])->get();
    $notifAntri  = \App\Models\Reservasi::with('user')
                    ->where('status','waiting')
                    ->orderBy('jadwal','asc')
                    ->take(5)->get();
    $totalNotif  = $notifMesin->count() + $notifAntri->count();
@endphp

{{-- ══ Sidebar ══ --}}
<div class="sidebar shadow-sm">
    <div class="sidebar-brand">
        <h4 class="mb-0">SpinTrack</h4>
    </div>
    <nav class="nav flex-column">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>
        <a href="{{ route('users') }}" class="nav-link {{ request()->routeIs('users') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Users
        </a>
        <a href="{{ route('reports') }}" class="nav-link {{ request()->routeIs('reports') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i> Reports
        </a>
        <a href="{{ route('settings') }}" class="nav-link {{ request()->routeIs('settings') ? 'active' : '' }}">
            <i class="bi bi-gear-fill"></i> Settings
        </a>
    </nav>
</div>

{{-- ══ Main Content ══ --}}
<div class="main-content">

    {{-- Topbar --}}
    <nav class="navbar-top">
        <div>
            <div class="breadcrumb-page">Pages / {{ $pageTitle }}</div>
            <div class="breadcrumb-title">{{ $pageTitle }}</div>
        </div>

        <div class="topbar-right">

            {{-- Dark / Light Toggle --}}
            <button class="icon-btn" id="theme-toggle" onclick="toggleTheme()" title="Dark/Light mode">
                <i class="bi bi-moon-fill" id="theme-icon"></i>
            </button>

            {{-- Bell Notifikasi --}}
            <div style="position:relative;">
                <button class="icon-btn" onclick="toggleNotif(event)" title="Notifikasi">
                    <i class="bi bi-bell-fill"></i>
                    @if($totalNotif > 0)
                        <span class="notif-badge">{{ $totalNotif > 9 ? '9+' : $totalNotif }}</span>
                    @endif
                </button>

                <div class="notif-dropdown" id="notif-dropdown">
                    <div class="notif-header">
                        <span>Notifikasi</span>
                        <button class="notif-clear" onclick="clearNotif()">Tandai semua dibaca</button>
                    </div>

                    {{-- Mesin siap diambil --}}
                    @foreach($notifMesin as $m)
                        <div class="notif-item">
                            <div class="notif-dot done"><i class="bi bi-check-circle-fill"></i></div>
                            <div>
                                <div class="notif-text">🔔 {{ $m->nama }} selesai — siap diambil!</div>
                                <div class="notif-time">Mesin {{ ucfirst($m->tipe) }}</div>
                            </div>
                        </div>
                    @endforeach

                    {{-- Antrian waiting --}}
                    @foreach($notifAntri as $a)
                        <div class="notif-item">
                            <div class="notif-dot waiting"><i class="bi bi-clock-fill"></i></div>
                            <div>
                                <div class="notif-text">⏳ {{ $a->user->name ?? 'Pelanggan' }} menunggu antrian</div>
                                <div class="notif-time">{{ \Carbon\Carbon::parse($a->jadwal)->diffForHumans() }}</div>
                            </div>
                        </div>
                    @endforeach

                    @if($totalNotif === 0)
                        <div class="notif-empty">
                            <i class="bi bi-bell-slash" style="font-size:1.4rem;display:block;margin-bottom:6px;"></i>
                            Tidak ada notifikasi
                        </div>
                    @endif
                </div>
            </div>

            {{-- Avatar + Profile Dropdown --}}
            <div style="position:relative;">
                <div class="user-avatar-btn" onclick="toggleProfile(event)" title="{{ $displayName }}">
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="avatar">
                    @else
                        {{ $initials }}
                    @endif
                </div>

                <div class="profile-dropdown" id="profile-dropdown">
                    <div class="profile-dd-header">
                        <div class="profile-dd-name">{{ $displayName }}</div>
                        <div class="profile-dd-email">{{ $user->email }}</div>
                    </div>
                    <a href="{{ route('settings') }}" class="profile-dd-item">
                        <i class="bi bi-person-fill"></i> Profile
                    </a>
                    <div class="profile-dd-item danger" onclick="document.getElementById('logout-form').submit()">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </div>
                </div>
            </div>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
    </nav>

    {{-- Page Content --}}
    <div class="content-area">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── Dark / Light Mode ─────────────────────────────────────────────────
const savedTheme = localStorage.getItem('spintrack_theme') || 'light';
applyTheme(savedTheme);

function toggleTheme() {
    const cur = document.documentElement.getAttribute('data-theme');
    applyTheme(cur === 'dark' ? 'light' : 'dark');
}

function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('spintrack_theme', theme);
    const icon = document.getElementById('theme-icon');
    if (icon) icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
}

// ── Notif Dropdown ────────────────────────────────────────────────────
function toggleNotif(e) {
    e.stopPropagation();
    const dd = document.getElementById('notif-dropdown');
    const pd = document.getElementById('profile-dropdown');
    pd.classList.remove('open');
    dd.classList.toggle('open');
}

function clearNotif() {
    document.getElementById('notif-dropdown').classList.remove('open');
}

// ── Profile Dropdown ──────────────────────────────────────────────────
function toggleProfile(e) {
    e.stopPropagation();
    const pd = document.getElementById('profile-dropdown');
    const nd = document.getElementById('notif-dropdown');
    nd.classList.remove('open');
    pd.classList.toggle('open');
}

// Klik di luar → tutup semua dropdown
document.addEventListener('click', () => {
    document.getElementById('notif-dropdown')?.classList.remove('open');
    document.getElementById('profile-dropdown')?.classList.remove('open');
});
</script>

</body>
</html>