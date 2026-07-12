@extends('admin.layout')
@section('title', 'Riwayat Rekomendasi')

@push('styles')
    <style>
        .history-table {
            font-size: 13px;
            border-collapse: collapse;
        }

        .history-table th {
            background: var(--bg-secondary);
            font-weight: 500;
            font-size: 11px;
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            color: var(--text-sec);
            text-align: left;
            letter-spacing: 0.3px;
        }

        .history-table tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background-color 0.15s;
        }

        .history-table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.01);
        }

        .history-table td {
            padding: 14px;
            vertical-align: middle;
        }

        /* TIME COLUMN */
        .col-time {
            font-size: 12px;
            color: var(--text-sec);
            white-space: nowrap;
            width: 140px;
        }

        /* PARAMETER COLUMNS */
        .col-param {
            min-width: 100px;
        }

        .param-values {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .param-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .param-label {
            font-size: 10px;
            color: var(--text-ter);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .param-value {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
        }

        /* REKOMENDASI UTAMA */
        .col-utama {
            min-width: 120px;
        }

        .badge-utama {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--green-light);
            color: var(--green-dark);
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* TOP-3 TEKNOLOGI */
        .col-top3 {
            min-width: 200px;
        }

        .tech-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .tech-row {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
        }

        .tech-rank {
            font-weight: 700;
            color: var(--text-primary);
            min-width: 20px;
        }

        .tech-name {
            color: var(--text-sec);
            flex: 1;
        }

        .tech-score {
            color: var(--green-med);
            font-weight: 600;
            background: rgba(34, 197, 94, 0.08);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 11px;
            white-space: nowrap;
        }

        /* SKOR COLUMN */
        .col-skor {
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            color: var(--green-med);
            width: 70px;
        }

        /* RESPONSE COLUMN */
        .col-resp {
            text-align: center;
            width: 90px;
        }

        .resp-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 14px;
        }

        .resp-fast {
            background: rgba(34, 197, 94, 0.1);
            color: var(--green-med);
        }

        .resp-slow {
            background: rgba(234, 179, 8, 0.1);
            color: var(--yellow);
        }

        /* ACTION COLUMN */
        .col-action {
            text-align: right;
            width: 80px;
        }

        .btn-del {
            background: #dc2626;
            color: #fff;
            border: 1px solid #dc2626;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: 500;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.15s;
            white-space: nowrap;
        }

        .btn-del:hover {
            background: #b91c1c;
            border-color: #b91c1c;
            box-shadow: 0 2px 4px rgba(220, 38, 38, 0.2);
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 60px 40px;
        }

        .empty-icon {
            font-size: 42px;
            margin-bottom: 16px;
        }

        .empty-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .empty-text {
            font-size: 13px;
            color: var(--text-sec);
            margin-bottom: 20px;
        }
    </style>
@endpush

@section('admin-content')

    <div class="page-header">
        <div>
            <div class="page-title">Riwayat Rekomendasi</div>
            <div class="page-sub">Semua permintaan rekomendasi yang pernah dibuat ({{ $riwayat->total() }} total)</div>
        </div>
        <a href="{{ route('rekomendasi.index') }}" class="btn btn-primary btn-sm">+ Rekomendasi Baru</a>
    </div>

    @if ($riwayat->count())
        <div class="card">
            <div class="table-wrap">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>BOD / COD / TSS</th>
                            <th>pH / Debit</th>
                            <th>Rekomendasi Utama</th>
                            <th>Top-3 Teknologi</th>
                            <th>Skor</th>
                            <th>Response</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $r)
                            <tr>
                                {{-- WAKTU --}}
                                <td class="col-time">
                                    {{ $r->created_at->format('d M Y') }}<br>
                                    <span
                                        style="color:var(--text-ter);font-size:11px;">{{ $r->created_at->format('H:i') }}</span>
                                </td>

                                {{-- PARAMETER LIMBAH --}}
                                <td class="col-param">
                                    <div class="param-values">
                                        <div class="param-item">
                                            <span class="param-label">BOD</span>
                                            <span class="param-value">{{ number_format($r->bod_input, 0) }}</span>
                                        </div>
                                        <div class="param-item">
                                            <span class="param-label">COD</span>
                                            <span class="param-value">{{ number_format($r->cod_input, 0) }}</span>
                                        </div>
                                        <div class="param-item">
                                            <span class="param-label">TSS</span>
                                            <span class="param-value">{{ number_format($r->tss_input, 0) }}</span>
                                        </div>
                                    </div>
                                </td>

                                {{-- PARAMETER OPERASIONAL --}}
                                <td class="col-param">
                                    <div class="param-values">
                                        <div class="param-item">
                                            <span class="param-label">pH</span>
                                            <span class="param-value">{{ number_format($r->ph ?? 7.0, 1) }}</span>
                                        </div>
                                        <div class="param-item">
                                            <span class="param-label">Debit</span>
                                            <span class="param-value">{{ number_format($r->debit ?? 100, 0) }}</span>
                                        </div>
                                    </div>
                                </td>

                                {{-- REKOMENDASI UTAMA --}}
                                <td class="col-utama">
                                    <span class="badge-utama">{{ $r->rekomendasi_utama }}</span>
                                </td>

                                {{-- TOP-3 TEKNOLOGI --}}
                                <td class="col-top3">
                                    @if (is_array($r->hasil_rekomendasi) && count($r->hasil_rekomendasi) > 0)
                                        <div class="tech-list">
                                            @foreach (array_slice($r->hasil_rekomendasi, 0, 3) as $idx => $item)
                                                <div class="tech-row">
                                                    <span class="tech-rank">#{{ $idx + 1 }}</span>
                                                    <span
                                                        class="tech-name">{{ $item['singkat'] ?? substr($item['teknologi'], 0, 10) }}</span>
                                                    <span class="tech-score">{{ number_format($item['skor'], 2) }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span style="color:var(--text-ter);">—</span>
                                    @endif
                                </td>

                                {{-- SKOR UTAMA --}}
                                <td class="col-skor">
                                    {{ number_format($r->skor_utama, 4) }}
                                </td>

                                {{-- RESPONSE TIME --}}
                                <td class="col-resp">
                                    @php
                                        $rt = $r->response_time_ms ?? 0;
                                        $respClass = $rt < 3000 ? 'resp-fast' : 'resp-slow';
                                        $respIcon = $rt < 3000 ? '✓' : '⚠';
                                    @endphp
                                    <span class="resp-badge {{ $respClass }}">
                                        {{ $respIcon }} {{ $rt }}<span style="font-size:10px;">ms</span>
                                    </span>
                                </td>

                                {{-- ACTION --}}
                                <td class="col-action">
                                    <form action="{{ route('riwayat.destroy', $r->id) }}" method="POST" class="form-del"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn-del btn-del-trigger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if ($riwayat->hasPages())
            <div style="margin-top:14px;font-size:13px;">
                {{ $riwayat->links() }}
            </div>
        @endif
    @else
        <div class="card">
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <div class="empty-title">Belum ada riwayat</div>
                <p class="empty-text">
                    Mulai gunakan sistem rekomendasi untuk mendapatkan saran teknologi pengolahan limbah.
                </p>
                <a href="{{ route('rekomendasi.index') }}" class="btn btn-primary">Mulai Rekomendasi</a>
            </div>
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.btn-del-trigger').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if (confirm('Yakin ingin menghapus riwayat ini?')) {
                    this.closest('.form-del').submit();
                }
            });
        });
    </script>
@endpush
