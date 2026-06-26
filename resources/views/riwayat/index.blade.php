@extends('layouts.app')
@section('title', 'Riwayat Rekomendasi')

@push('styles')
    <style>
        .wrap {
            max-width: 920px;
            margin: 0 auto;
            padding: 32px 24px;
        }

        .detail-expand {
            font-size: 12px;
            color: var(--text-sec);
        }

        .rec-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--green-light);
            color: var(--green-dark);
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
        }

        .top3-list {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .top3-item {
            font-size: 11px;
            color: var(--text-sec);
        }

        .top3-item strong {
            color: var(--text-primary);
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 16px;
            font-size: 13px;
            color: var(--text-sec);
        }

        .rt-fast {
            color: var(--green-med);
            font-weight: 500;
        }

        .rt-slow {
            color: #ca8a04;
            font-weight: 500;
        }
    </style>
@endpush

@section('content')
    <div class="wrap">

        <div class="page-header">
            <div>
                <div class="page-title">Riwayat Rekomendasi</div>
                <div class="page-sub">Semua permintaan rekomendasi yang pernah Anda buat</div>
            </div>
            <a href="{{ route('rekomendasi.index') }}" class="btn btn-primary btn-sm">
                + Rekomendasi Baru
            </a>
        </div>

        @if ($riwayat->count())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>BOD in</th>
                            <th>COD in</th>
                            <th>TSS in</th>
                            <th>Rekomendasi Utama</th>
                            <th>Top-3 Teknologi</th>
                            <th>Skor</th>
                            <th>Resp.</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $r)
                            <tr>
                                <td>
                                    <div style="font-size:12px;font-weight:500;">{{ $r->created_at->format('d M Y') }}</div>
                                    <div style="font-size:11px;color:var(--text-ter);">{{ $r->created_at->format('H:i:s') }}
                                    </div>
                                </td>
                                <td>{{ number_format($r->bod_input, 1) }}</td>
                                <td>{{ number_format($r->cod_input, 1) }}</td>
                                <td>{{ number_format($r->tss_input, 1) }}</td>
                                <td>
                                    <span class="rec-chip">{{ $r->rekomendasi_utama }}</span>
                                </td>
                                <td>
                                    @if (is_array($r->hasil_rekomendasi) && count($r->hasil_rekomendasi) > 0)
                                        <div class="top3-list">
                                            @foreach (array_slice($r->hasil_rekomendasi, 0, 3) as $idx => $item)
                                                <div class="top3-item">
                                                    <strong>#{{ $idx + 1 }}</strong>
                                                    {{ $item['singkat'] ?? $item['teknologi'] }}
                                                    <span
                                                        style="color:var(--text-ter);">({{ number_format($item['skor'], 3) }})</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="detail-expand">—</span>
                                    @endif
                                </td>
                                <td>{{ number_format($r->skor_utama, 4) }}</td>
                                <td>
                                    <span class="{{ ($r->response_time_ms ?? 0) < 3000 ? 'rt-fast' : 'rt-slow' }}">
                                        {{ $r->response_time_ms }} ms
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('riwayat.destroy', $r->id) }}" method="POST" class="form-del">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm btn-del-trigger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <span>Menampilkan {{ $riwayat->firstItem() }}–{{ $riwayat->lastItem() }} dari {{ $riwayat->total() }}
                    riwayat</span>
                {{ $riwayat->links() }}
            </div>
        @else
            <div class="card">
                <div style="text-align:center;padding:60px 40px;">
                    <div style="font-size:42px;margin-bottom:16px;">📋</div>
                    <div style="font-size:16px;font-weight:600;margin-bottom:6px;">Belum ada riwayat</div>
                    <p style="font-size:13px;color:var(--text-sec);margin-bottom:20px;">
                        Mulai gunakan sistem rekomendasi untuk mendapatkan saran teknologi pengolahan limbah.
                    </p>
                    <a href="{{ route('rekomendasi.index') }}" class="btn btn-primary">Mulai Rekomendasi</a>
                </div>
            </div>
        @endif

    </div>
@endsection
