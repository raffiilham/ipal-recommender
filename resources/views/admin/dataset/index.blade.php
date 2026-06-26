@extends('admin.layout')
@section('title', 'Dataset WWTP')

@section('admin-content')

    <div class="page-header">
        <div>
            <div class="page-title">Dataset WWTP</div>
            <div class="page-sub">{{ $totalRating }} entri rating dari {{ $totalWwtp }} instalasi unik</div>
        </div>
    </div>

    {{-- TOOLBAR --}}
    <div class="toolbar">
        <div class="toolbar-left">
            <form method="GET" action="{{ route('admin.dataset.index') }}" style="display:flex;gap:8px;align-items:center;">
                <div class="search-box">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#a0a0a0"
                        stroke-width="2.5">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                    <input name="search" placeholder="Cari WWTP ID..." value="{{ request('search') }}"
                        style="width:160px;">
                </div>
                <select name="teknologi_id" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Teknologi</option>
                    @foreach ($teknologis as $t)
                        <option value="{{ $t->id }}" {{ request('teknologi_id') == $t->id ? 'selected' : '' }}>
                            {{ $t->nama_singkat ?? $t->nama }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>WWTP ID</th>
                    <th>Teknologi</th>
                    <th>BOD in</th>
                    <th>COD in</th>
                    <th>TSS in</th>
                    <th>BOD Red.</th>
                    <th>COD Red.</th>
                    <th>Rating</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wwtps as $w)
                    <tr>
                        <td style="font-weight:600;">{{ $w->wwtp_id }}</td>
                        <td>
                            <span class="badge badge-green" style="font-size:11px;">
                                {{ $w->teknologi->nama_singkat ?? Str::limit($w->teknologi->nama, 20) }}
                            </span>
                        </td>
                        <td>{{ number_format($w->bod_input, 1) }}</td>
                        <td>{{ number_format($w->cod_input, 1) }}</td>
                        <td>{{ number_format($w->tss_input, 1) }}</td>
                        <td>
                            @if ($w->bod_reduction_pct)
                                <span
                                    style="color:{{ $w->bod_reduction_pct >= 85 ? 'var(--green)' : ($w->bod_reduction_pct >= 70 ? '#ca8a04' : 'var(--red)') }};font-weight:500;">
                                    {{ number_format($w->bod_reduction_pct, 1) }}%
                                </span>
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if ($w->cod_reduction_pct)
                                {{ number_format($w->cod_reduction_pct, 1) }}%
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            <span class="rating r{{ $w->rating }}">★ {{ $w->rating }}</span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                {{-- <ahref="route('admin.dataset.edit',$w->id)" class="btn btn-outline btn-sm">Edit</a> --}}
                                <form action="{{ route('admin.dataset.destroy', $w->id) }}" method="POST"
                                    class="form-del">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-del-trigger"
                                        style="background:#dc2626;color:#fff;border:1px solid #dc2626;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:40px;color:var(--text-sec);">
                            Tidak ada data.
                            <a href="{{ route('admin.dataset.create') }}" style="color:var(--green-med);">Tambah data
                                manual</a>
                            atau upload CSV.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Summary --}}
    <div class="pagination-wrapper">
        <span class="pagination-info">
            Showing {{ $wwtps->firstItem() ?? 0 }} to {{ $wwtps->lastItem() ?? 0 }} of {{ $wwtps->total() }} results
        </span>

        <div class="pagination-container">
            {{ $wwtps->appends(request()->all())->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <style>
        /* ==========================================================================
                                                                                                                               TOOLBAR & FILTER STYLING
                                                                                                                               ========================================================================== */
        .toolbar {
            margin-bottom: 16px;
        }

        .search-box {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0 14px;
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 8px;
            height: 38px;
            transition: all 0.2s ease;
        }

        .search-box:focus-within {
            border-color: var(--green-med);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }

        .search-box input {
            border: none;
            outline: none;
            font-size: 13px;
            color: var(--text);
            background: transparent;
            height: 100%;
        }

        /* Custom Dropdown Filter */
        .toolbar select.form-control {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23707070' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'></polyline></svg>");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 13px;
            background-color: #ffffff;
            padding: 0 36px 0 14px !important;
            height: 38px;
            border: 1px solid var(--line);
            border-radius: 8px;
            font-size: 13px;
            color: var(--text);
            outline: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .toolbar select.form-control:focus {
            border-color: var(--green-med);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }


        /* ==========================================================================
                                                                                                                               PAGINATION STYLING
                                                                                                                               ========================================================================== */
        .pagination-wrapper {
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 16px;
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 12px;
        }

        .pagination-info {
            font-size: 13px;
            color: var(--text-sec);
            font-weight: 500;
        }

        .pagination-container {
            display: flex;
            align-items: center;
        }

        /* Sembunyikan teks deskripsi bawaan Laravel agar tidak double dan numpuk */
        .pagination-container nav>div:first-child,
        .pagination-container p {
            display: none !important;
        }

        .pagination {
            margin: 0 !important;
            display: flex !important;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            list-style: none;
            padding: 0;
        }

        /* Sembunyikan tombol 'Previous' dan 'Next' bawaan Laravel */
        .pagination .page-item:first-child,
        .pagination .page-item:last-child {
            display: none !important;
        }

        .page-item {
            margin: 0 !important;
        }

        /* Paksa semua tipe tombol angka (baik berupa link maupun span statis) */
        .pagination .page-item .page-link,
        .pagination .page-item a,
        .pagination .page-item span {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 12px !important;
            border: 1px solid var(--line) !important;
            border-radius: 8px !important;
            background: #ffffff !important;
            color: var(--text) !important;
            text-decoration: none !important;
            font-size: 13px;
            font-weight: 500;
            line-height: 1;
            box-shadow: none !important;
            transition: all 0.2s ease;
        }

        /* Hover State */
        .pagination .page-item a:hover,
        .pagination .page-item .page-link:hover {
            background: #f8fafc !important;
            border-color: var(--green-med) !important;
            color: var(--green-dark) !important;
        }

        /* Active State (Halaman yang sedang dibuka) */
        .pagination .page-item.active .page-link,
        .pagination .page-item.active span {
            background: var(--green-med) !important;
            border-color: var(--green-med) !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        .page-item.disabled {
            display: none !important;
        }

        .page-link:focus {
            box-shadow: none !important;
            outline: none;
        }

        /* ==========================================================================
                                                                                                               RESPONSIVE MOBILE
                                                                                                               ========================================================================== */
        @media (max-width: 768px) {

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            .toolbar form {
                width: 100%;
                flex-direction: column;
                align-items: stretch !important;
            }

            .toolbar-left {
                width: 100%;
            }

            .search-box {
                width: 100%;
            }

            .search-box input {
                width: 100% !important;
            }

            .toolbar select.form-control {
                width: 100%;
            }

            /* TABLE RESPONSIVE */
            .table-wrap {
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                border-radius: 12px;
            }

            .table-wrap table {
                min-width: 850px;
            }

            /* Scrollbar mobile */
            .table-wrap::-webkit-scrollbar {
                height: 6px;
            }

            .table-wrap::-webkit-scrollbar-thumb {
                background: #d1d5db;
                border-radius: 20px;
            }

            /* Pagination */
            .pagination-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }

            .pagination {
                justify-content: flex-start;
            }
        }
    </style>

@endsection
