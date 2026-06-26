<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IPAL Recommender')</title>
    <style>
        /* ── DESIGN TOKENS ─────────────────────────────────────────── */
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f6f6f2;
            --bg-tertiary: #efefea;
            --text-primary: #1a1a1a;
            --text-sec: #6b6b6b;
            --text-ter: #a0a0a0;
            --border: #e5e5e0;
            --border-med: #d0d0c8;
            --green: #3B6D11;
            --green-med: #639922;
            --green-light: #EAF3DE;
            --green-dark: #27500A;
            --red: #dc2626;
            --red-light: #fef2f2;
            --yellow-light: #fefce8;
            --yellow: #ca8a04;
            --r-sm: 6px;
            --r-md: 8px;
            --r-lg: 12px;
            --r-xl: 16px;
        }

        /* ── RESET ─────────────────────────────────────────────────── */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            font-size: 14px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg-secondary);
            color: var(--text-primary);
            line-height: 1.55;
            min-height: 100vh;
            overflow-x: hidden;
            width: 100%;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
            font-size: inherit;
        }

        /* ── NAVBAR ─────────────────────────────────────────────────── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 200;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            padding: 0 28px;
            background: var(--bg-primary);
            border-bottom: 1px solid var(--border);
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .nav-logo {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .nav-logo svg {
            width: 16px;
            height: 16px;
            fill: white;
        }

        .nav-title {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: -.2px;
        }

        .nav-links {
            display: flex;
            gap: 4px;
        }

        .nav-link {
            padding: 5px 10px;
            border-radius: var(--r-md);
            font-size: 13px;
            color: var(--text-sec);
            transition: background .15s, color .15s;
            white-space: nowrap;
        }

        .nav-link:hover {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .nav-link.active {
            background: var(--green-light);
            color: var(--green-dark);
            font-weight: 500;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-badge {
            background: var(--green-light);
            color: var(--green-dark);
            font-size: 10px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
            letter-spacing: .3px;
            text-transform: uppercase;
        }

        .nav-user {
            font-size: 13px;
            color: var(--text-sec);
        }

        .btn-logout {
            background: transparent;
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            padding: 4px 12px;
            font-size: 12px;
            color: var(--text-sec);
            cursor: pointer;
            transition: background .15s;
        }

        .btn-logout:hover {
            background: var(--bg-secondary);
        }

        /* ── FLASH MESSAGES ─────────────────────────────────────────── */
        .flash-wrap {
            max-width: 920px;
            margin: 16px auto 0;
            padding: 0 24px;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 16px;
            border-radius: var(--r-md);
            font-size: 13px;
            margin-bottom: 10px;
        }

        .alert-success {
            background: var(--green-light);
            color: var(--green-dark);
            border: 1px solid #c6e09a;
        }

        .alert-error {
            background: var(--red-light);
            color: var(--red);
            border: 1px solid #fca5a5;
        }

        .alert-icon {
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* ── SHARED COMPONENTS ──────────────────────────────────────── */
        .card {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 22px;
            margin-bottom: 18px;
        }

        .card-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dot-green {
            background: var(--green-med);
        }

        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 18px 0;
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border-radius: var(--r-md);
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all .15s;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--green);
            color: #fff;
        }

        .btn-primary:hover {
            background: #2d550d;
        }

        .btn-primary:disabled {
            background: #8aab5c;
            cursor: not-allowed;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-sec);
        }

        .btn-outline:hover {
            background: var(--bg-secondary);
        }

        .btn-danger {
            background: transparent;
            border: 1px solid #fca5a5;
            color: var(--red);
        }

        .btn-danger:hover {
            background: var(--red-light);
        }

        .btn-sm {
            padding: 5px 12px;
            font-size: 12px;
        }

        .btn-full {
            width: 100%;
        }

        /* FORM */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 14px;
        }

        .form-label {
            font-size: 12px;
            color: var(--text-sec);
            font-weight: 500;
        }

        .form-control {
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            padding: 8px 12px;
            font-size: 13px;
            color: var(--text-primary);
            background: var(--bg-primary);
            outline: none;
            width: 100%;
            transition: border-color .15s, box-shadow .15s;
        }

        .form-control:focus {
            border-color: var(--green-med);
            box-shadow: 0 0 0 3px rgba(99, 153, 34, .12);
        }

        .form-control.is-invalid {
            border-color: var(--red);
        }

        .form-hint {
            font-size: 11px;
            color: var(--text-ter);
        }

        .form-grid2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .form-grid3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 14px;
        }

        /* TABLE */
        .table-wrap {
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead {
            background: var(--bg-secondary);
        }

        th {
            padding: 10px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-sec);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            letter-spacing: .2px;
        }

        td {
            padding: 10px 16px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-primary);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #fafaf8;
        }

        /* BADGES */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            white-space: nowrap;
        }

        .badge-green {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .badge-gray {
            background: var(--bg-tertiary);
            color: var(--text-sec);
            border: 1px solid var(--border);
        }

        .badge-yellow {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-red {
            background: var(--red-light);
            color: var(--red);
        }

        /* RATING PILLS */
        .rating {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .r5,
        .r4 {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .r3 {
            background: #fef3c7;
            color: #856404;
        }

        .r2 {
            background: #ffedd5;
            color: #9a3412;
        }

        .r1 {
            background: var(--red-light);
            color: var(--red);
        }

        /* PAGE HEADER */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 12px;
        }

        .page-title {
            font-size: 17px;
            font-weight: 600;
        }

        .page-sub {
            font-size: 13px;
            color: var(--text-sec);
            margin-top: 3px;
        }

        /* TOOLBAR */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            padding: 7px 12px;
            background: var(--bg-primary);
        }

        .search-box input {
            border: none;
            outline: none;
            font-size: 13px;
            background: transparent;
            width: 200px;
        }

        /* CARD HEADER */
        .card-header {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .btn-row {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            margin-top: 12px;
        }

        /* ── NAVBAR LAYOUT ─────────────────────────────────────────────
           Struktur flex (1 baris HTML, diatur ulang lewat CSS):
             .nav-left   -> brand (kiri)
             .nav-right  -> user + logout (kanan, di baris atas)
             .nav-links  -> menu (kanan setelah nav-right di desktop,
                                  pindah ke baris baru penuh di mobile)
        --------------------------------------------------------------- */
        .navbar {
            justify-content: space-between;
        }

        .nav-left {
            order: 1;
        }

        .nav-links {
            order: 2;
            margin-left: 28px;
        }

        .nav-right {
            order: 3;
            margin-left: auto;
        }

        /* ── DESKTOP (>= 641px) ─────────────────────────────────────── */
        @media (min-width: 641px) {
            .navbar {
                height: 52px;
            }
        }

        /* ── MOBILE (<= 640px) ──────────────────────────────────────── */
        @media (max-width: 640px) {
            .navbar {
                padding: 8px 12px 0;
            }

            .nav-left {
                order: 1;
            }

            .nav-right {
                order: 2;
                margin-left: 0;
                gap: 6px;
            }

            .nav-links {
                order: 3;
                margin-left: 0;
                width: 100%;
                gap: 4px;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                padding: 8px 0;
                border-top: 1px solid var(--border);
                margin-top: 8px;
            }

            .nav-title {
                font-size: 13px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 140px;
            }

            .nav-user {
                font-size: 11px;
                max-width: 90px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .nav-badge {
                font-size: 9px;
                padding: 2px 6px;
            }

            .btn-logout {
                padding: 4px 10px;
                font-size: 11px;
            }

            .nav-link {
                flex-shrink: 0;
                white-space: nowrap;
                font-size: 12px;
                padding: 6px 10px;
            }

            .form-grid2,
            .form-grid3 {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">
        <div class="nav-left">
            <div class="nav-brand">
                <div class="nav-logo">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M12 2C8 2 4 6 4 10c0 5 8 12 8 12s8-7 8-12c0-4-4-8-8-8zm0 10.5c-1.4 0-2.5-1.1-2.5-2.5S10.6 7.5 12 7.5 14.5 8.6 14.5 10 13.4 12.5 12 12.5z" />
                    </svg>
                </div>
                <span class="nav-title">TPA Supit Urang</span>
            </div>
        </div>

        <div class="nav-right">
            @auth
                @if (auth()->user()->isAdmin())
                    <span class="nav-badge">Admin</span>
                @endif
                <span class="nav-user">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            @endauth
        </div>

        @auth
            <div class="nav-links">
                @if (!auth()->user()->isAdmin())
                    <a href="{{ route('bakumutu.index') }}"
                        class="nav-link {{ request()->routeIs('bakumutu.index') ? 'active' : '' }}">
                        Cek Baku Mutu
                    </a>
                    <a href="{{ route('bakumutu.riwayat') }}"
                        class="nav-link {{ request()->routeIs('bakumutu.riwayat') ? 'active' : '' }}">
                        Riwayat Cek Baku Mutu
                    </a>
                    <a href="{{ route('ltp.import') }}"
                        class="nav-link {{ request()->routeIs('ltp.import') ? 'active' : '' }}">
                        Import Data LTP
                    </a>
                @endif
            </div>
        @endauth
    </nav>

    {{-- FLASH --}}
    {{-- @if (session('success') || $errors->any())
        <div class="flash-wrap">
            @if (session('success'))
                <div class="alert alert-success">
                    <span class="alert-icon">✓</span>
                    {{ session('success') }}
                </div>
            @endif
            @foreach ($errors->all() as $err)
                <div class="alert alert-error">
                    <span class="alert-icon">✕</span>
                    {{ $err }}
                </div>
            @endforeach
        </div>
    @endif --}}

    @yield('content')

    {{-- MODAL KONFIRMASI HAPUS --}}
    <div id="confirm-modal"
        style="display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;">
        <div onclick="closeConfirm()"
            style="position:absolute;inset:0;background:rgba(0,0,0,.4);backdrop-filter:blur(2px);"></div>
        <div
            style="position:relative;background:#fff;border-radius:var(--r-lg);padding:28px 28px 22px;width:100%;max-width:380px;margin:0 20px;box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div style="font-size:15px;font-weight:600;color:var(--text-primary);margin-bottom:6px;" id="modal-title">
                Hapus data ini?</div>
            <div style="font-size:13px;color:var(--text-sec);margin-bottom:22px;line-height:1.6;" id="modal-desc">Data
                yang dihapus tidak dapat dikembalikan.</div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button onclick="closeConfirm()"
                    style="background:transparent;border:1px solid var(--border);border-radius:var(--r-md);padding:8px 18px;font-size:13px;color:var(--text-sec);cursor:pointer;font-family:inherit;">Batal</button>
                <button id="modal-confirm-btn"
                    style="background:#dc2626;border:none;border-radius:var(--r-md);padding:8px 18px;font-size:13px;font-weight:500;color:#fff;cursor:pointer;font-family:inherit;">Hapus</button>
            </div>
        </div>
    </div>

    <script>
        var _confirmCallback = null;

        function showConfirm(title, desc, icon, btnLabel, btnColor, callback) {
            document.getElementById('modal-title').textContent = title || 'Hapus data ini?';
            document.getElementById('modal-desc').textContent = desc || 'Data yang dihapus tidak dapat dikembalikan.';
            // document.getElementById('modal-icon').textContent = icon || '🗑️';
            var btn = document.getElementById('modal-confirm-btn');
            btn.textContent = btnLabel || 'Hapus';
            btn.style.background = btnColor || '#dc2626';
            _confirmCallback = callback;
            document.getElementById('confirm-modal').style.display = 'flex';
        }

        function closeConfirm() {
            document.getElementById('confirm-modal').style.display = 'none';
            _confirmCallback = null;
        }

        document.getElementById('modal-confirm-btn').addEventListener('click', function() {
            if (_confirmCallback) _confirmCallback();
            closeConfirm();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeConfirm();
        });

        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.btn-del-trigger');
            if (!btn) return;
            var form = btn.closest('.form-del');
            showConfirm(
                'Hapus data ini?',
                'Data yang dihapus tidak dapat dikembalikan.',
                '🗑️', 'Hapus', '#dc2626',
                function() {
                    form.submit();
                }
            );
        });
    </script>

    @stack('scripts')
</body>

</html>
