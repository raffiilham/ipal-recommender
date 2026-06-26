@extends('layouts.app')

@push('styles')
    <style>
        /* HEADER SECTION SIDEBAR */
        .sidebar-section-title {
            display: flex;
            align-items: center;

            padding: 12px 16px 6px;
            /* sebelumnya 20px 18px 10px */
            margin-top: 8px;
            /* sebelumnya 14px */

            font-size: 10px;
            font-weight: 700;

            color: #58713D;

            text-transform: uppercase;
            letter-spacing: 1px;

            position: relative;
            line-height: 1.2;
        }

        /* garis bawah kecil */
        .sidebar-section-title::after {
            content: '';
            position: absolute;

            left: 16px;
            bottom: 0;

            width: 18px;
            height: 2px;

            background: #8AAA68;
            border-radius: 99px;
        }

        /* HEADER PERTAMA jangan ada jarak atas */
        .sidebar-inner .sidebar-section-title:first-child {
            margin-top: 0;
        }

        /* rapatkan item menu */
        .sidebar a {
            padding: 8px 16px !important;
            /* sebelumnya 9px */
        }

        .layout {
            display: flex;
            min-height: calc(100vh - 52px);
        }

        /* SIDEBAR */
        .sidebar {
            width: 210px;
            flex-shrink: 0;
            background: var(--bg-primary);
            border-right: 1px solid var(--border);
            padding: 20px 0;
            position: sticky;
            top: 52px;
            height: calc(100vh - 52px);
            overflow-y: auto;
            overflow-x: hidden;
            transition: width .25s ease, padding .25s ease;
        }



        .sidebar.collapsed {
            width: 0;
            padding: 0;
            border-right: none;
        }

        .sidebar-inner {
            width: 210px;
            transition: opacity .2s ease;
        }

        .sidebar.collapsed .sidebar-inner {
            opacity: 0;
            pointer-events: none;
        }

        /* TOGGLE BUTTON di navbar */
        .sidebar-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: var(--r-md);
            border: 1px solid var(--border);
            background: transparent;
            cursor: pointer;
            color: var(--text-sec);
            transition: background .15s;
            flex-shrink: 0;

            /* FIX SPACING: Menggunakan margin negatif untuk mendekatkan ke icon logo */
            margin-right: -12px;
            margin-left: 1px;
        }

        .sidebar-toggle:hover {
            background-color: #3B6D11;
        }

        /* MAIN */
        .admin-main {
            flex: 1;
            padding: 28px;
            min-width: 0;
            overflow: auto;
            transition: all .25s ease;
        }
    </style>
@endpush

@section('content')

    {{-- INJECT TOGGLE BUTTON KE NAVBAR --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Buat tombol toggle
            var btn = document.createElement('button');
            btn.className = 'sidebar-toggle';
            btn.title = 'Buka/Tutup Sidebar';
            btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="3" y1="6"  x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>`;

            // Sisipkan ke navbar (.nav-left) di posisi PALING DEPAN
            var navLeft = document.querySelector('.nav-left');
            if (navLeft) {
                navLeft.prepend(btn);
            }

            // Toggle logic
            var sidebar = document.getElementById('admin-sidebar');
            var isOpen = localStorage.getItem('sidebar') !== 'closed';

            function applyState() {
                if (isOpen) {
                    sidebar.classList.remove('collapsed');
                } else {
                    sidebar.classList.add('collapsed');
                }
            }

            applyState();

            btn.addEventListener('click', function() {
                isOpen = !isOpen;
                localStorage.setItem('sidebar', isOpen ? 'open' : 'closed');
                applyState();
            });
        });
    </script>

    <div class="layout">

        {{-- SIDEBAR --}}
        <aside class="sidebar" id="admin-sidebar">
            <div class="sidebar-inner">

                <div class="sidebar-section-title">
                    Utama
                </div>

                <a href="{{ route('admin.dashboard') }}"
                    style="display:flex;align-items:center;gap:9px;padding:9px 16px;font-size:13px;text-decoration:none;
                {{ request()->routeIs('admin.dashboard') ? 'background:var(--green-light);color:var(--green-dark);font-weight:600;border-right:2px solid var(--green);' : 'color:var(--text-sec);border-right:2px solid transparent;' }}
                transition:background .12s;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"
                        style="flex-shrink:0;opacity:.7">
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                    </svg>
                    Dashboard
                </a>

                <div class="sidebar-section-title">
                    Rekomendasi Teknologi
                </div>

                <a href="{{ route('rekomendasi.index') }}"
                    style="display:flex;align-items:center;gap:9px;padding:9px 16px;font-size:13px;text-decoration:none;
                {{ request()->routeIs('rekomendasi.*') ? 'background:var(--green-light);color:var(--green-dark);font-weight:600;border-right:2px solid var(--green);' : 'color:var(--text-sec);border-right:2px solid transparent;' }}
                transition:background .12s;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"
                        style="flex-shrink:0;opacity:.7">
                        <path
                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                    </svg>
                    Coba Rekomendasi
                </a>

                <a href="{{ route('riwayat.index') }}"
                    style="display:flex;align-items:center;gap:9px;padding:9px 16px;font-size:13px;text-decoration:none;
                {{ request()->routeIs('riwayat.*') ? 'background:var(--green-light);color:var(--green-dark);font-weight:600;border-right:2px solid var(--green);' : 'color:var(--text-sec);border-right:2px solid transparent;' }}
                transition:background .12s;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"
                        style="flex-shrink:0;opacity:.7">
                        <path
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Riwayat Rekomendasi
                </a>

                {{-- <div
                    style="padding:12px 16px 6px;font-size:10px;font-weight:700;color:var(--text-ter);text-transform:uppercase;letter-spacing:.6px;">
                    Teknologi</div> --}}

                <a href="{{ route('admin.dataset.index') }}"
                    style="display:flex;align-items:center;gap:9px;padding:9px 16px;font-size:13px;text-decoration:none;
                {{ request()->routeIs('admin.dataset.*') ? 'background:var(--green-light);color:var(--green-dark);font-weight:600;border-right:2px solid var(--green);' : 'color:var(--text-sec);border-right:2px solid transparent;' }}
                transition:background .12s;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"
                        style="flex-shrink:0;opacity:.7">
                        <path fill-rule="evenodd"
                            d="M1.5 5.625c0-1.036.84-1.875 1.875-1.875h17.25c1.035 0 1.875.84 1.875 1.875v12.75c0 1.035-.84 1.875-1.875 1.875H3.375A1.875 1.875 0 0 1 1.5 18.375V5.625ZM21 9.375A.375.375 0 0 0 20.625 9h-7.5a.375.375 0 0 0-.375.375v1.5c0 .207.168.375.375.375h7.5a.375.375 0 0 0 .375-.375v-1.5Zm0 3.75a.375.375 0 0 0-.375-.375h-7.5a.375.375 0 0 0-.375.375v1.5c0 .207.168.375.375.375h7.5a.375.375 0 0 0 .375-.375v-1.5Zm0 3.75a.375.375 0 0 0-.375-.375h-7.5a.375.375 0 0 0-.375.375v1.5c0 .207.168.375.375.375h7.5a.375.375 0 0 0 .375-.375v-1.5ZM10.875 18.75a.375.375 0 0 0 .375-.375v-1.5a.375.375 0 0 0-.375-.375h-7.5a.375.375 0 0 0-.375.375v1.5c0 .207.168.375.375.375h7.5ZM3.375 15h7.5a.375.375 0 0 0 .375-.375v-1.5a.375.375 0 0 0-.375-.375h-7.5a.375.375 0 0 0-.375.375v1.5c0 .207.168.375.375.375Zm0-3.75h7.5a.375.375 0 0 0 .375-.375v-1.5A.375.375 0 0 0 10.875 9h-7.5A.375.375 0 0 0 3 9.375v1.5c0 .207.168.375.375.375Z"
                            clip-rule="evenodd" />
                    </svg>
                    Data Referensi WWTP
                </a>


                <a href="{{ route('admin.teknologi.index') }}"
                    style="display:flex;align-items:center;gap:9px;padding:9px 16px;font-size:13px;text-decoration:none;
                {{ request()->routeIs('admin.teknologi.*') ? 'background:var(--green-light);color:var(--green-dark);font-weight:600;border-right:2px solid var(--green);' : 'color:var(--text-sec);border-right:2px solid transparent;' }}
                transition:background .12s;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"
                        style="flex-shrink:0;opacity:.7">
                        <path fill-rule="evenodd"
                            d="M12 6.75a5.25 5.25 0 0 1 6.775-5.025.75.75 0 0 1 .313 1.248l-3.32 3.319c.063.475.276.934.641 1.299.365.365.824.578 1.3.64l3.318-3.319a.75.75 0 0 1 1.248.313 5.25 5.25 0 0 1-5.472 6.756c-1.018-.086-1.87.1-2.309.634L7.344 21.3A3.298 3.298 0 1 1 2.7 16.657l8.684-7.151c.533-.44.72-1.291.634-2.309A5.342 5.342 0 0 1 12 6.75ZM4.117 19.125a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75h-.008a.75.75 0 0 1-.75-.75v-.008Z"
                            clip-rule="evenodd" />
                        <path
                            d="m10.076 8.64-2.201-2.2V4.874a.75.75 0 0 0-.364-.643l-3.75-2.25a.75.75 0 0 0-.916.113l-.75.75a.75.75 0 0 0-.113.916l2.25 3.75a.75.75 0 0 0 .643.364h1.564l2.062 2.062 1.575-1.297Z" />
                        <path fill-rule="evenodd"
                            d="m12.556 17.329 4.183 4.182a3.375 3.375 0 0 0 4.773-4.773l-3.306-3.305a6.803 6.803 0 0 1-1.53.043c-.394-.034-.682-.006-.867.042a.589.589 0 0 0-.167.063l-3.086 3.748Zm3.414-1.36a.75.75 0 0 1 1.06 0l1.875 1.876a.75.75 0 1 1-1.06 1.06L15.97 17.03a.75.75 0 0 1 0-1.06Z"
                            clip-rule="evenodd" />
                    </svg>
                    Teknologi Pengolahan
                </a>


                <div class="sidebar-section-title">
                    Evaluasi Baku Mutu
                </div>

                <a href="{{ route('bakumutu.index') }}"
                    style="display:flex;align-items:center;gap:9px;padding:9px 16px;font-size:13px;text-decoration:none;
    {{ request()->routeIs('bakumutu.index') ? 'background:var(--green-light);color:var(--green-dark);font-weight:600;border-right:2px solid var(--green);' : 'color:var(--text-sec);border-right:2px solid transparent;' }}
    transition:background .12s;">

                    <!-- Icon baru: Laboratory / Flask -->
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"
                        style="flex-shrink:0;opacity:.7">
                        <path
                            d="M9 2v2h1v5.59l-4.29 7.43A2 2 0 0 0 7.42 20h9.16a2 2 0 0 0 1.71-2.98L14 9.59V4h1V2H9zm2 7.59V4h2v5.59l4.29 7.41H6.71L11 9.59z" />
                    </svg>
                    Cek Baku Mutu
                </a>

                <a href="{{ route('bakumutu.riwayat') }}"
                    style="display:flex;align-items:center;gap:9px;padding:9px 16px;font-size:13px;text-decoration:none;
                {{ request()->routeIs('bakumutu.riwayat') ? 'background:var(--green-light);color:var(--green-dark);font-weight:600;border-right:2px solid var(--green);' : 'color:var(--text-sec);border-right:2px solid transparent;' }}
                transition:background .12s;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"
                        style="flex-shrink:0;opacity:.7">
                        <path
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Riwayat Baku Mutu
                </a>


                <div class="sidebar-section-title">
                    Manajemen Dataset
                </div>

                <a href="{{ route('admin.ltp.import') }}"
                    style="display:flex;align-items:center;gap:9px;padding:9px 16px;font-size:13px;text-decoration:none;
    {{ request()->routeIs('admin.ltp.*') ? 'background:var(--green-light);color:var(--green-dark);font-weight:600;border-right:2px solid var(--green);' : 'color:var(--text-sec);border-right:2px solid transparent;' }}
    transition:background .12s;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"
                        style="flex-shrink:0;opacity:.7">
                        <path d="M9 16h6v-6h4l-7-7-7 7h4v6zm-4 2h14v2H5v-2z" />
                    </svg>
                    Dataset LTP
                </a>

                {{-- <a href="{{ route('ltp.export') }}"
                    style="display:flex;align-items:center;gap:9px;padding:9px 16px;font-size:13px;text-decoration:none;
    {{ request()->routeIs('ltp.export*') ? 'background:var(--green-light);color:var(--green-dark);font-weight:600;border-right:2px solid var(--green);' : 'color:var(--text-sec);border-right:2px solid transparent;' }}
    transition:background .12s;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"
                        style="flex-shrink:0;opacity:.7">
                        <path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z" />
                    </svg>
                    Export Dataset
                </a> --}}

            </div>
        </aside>

        {{-- MAIN --}}
        <main class="admin-main">

            {{-- Flash --}}
            @if (session('success') || $errors->any())
                @if (session('success'))
                    <div class="alert alert-success" style="margin-bottom:16px;">✓ {{ session('success') }}</div>
                @endif
                @foreach ($errors->all() as $err)
                    <div class="alert alert-error" style="margin-bottom:10px;">✕ {{ $err }}</div>
                @endforeach
            @endif

            @yield('admin-content')
        </main>

    </div>
@endsection
