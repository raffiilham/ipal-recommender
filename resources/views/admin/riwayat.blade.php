@extends('admin.layout')
@section('title', 'Riwayat Rekomendasi')

@section('admin-content')

    <div class="page-header">
        <div>
            <div class="page-title">Riwayat Rekomendasi</div>
            <div class="page-sub">Semua permintaan rekomendasi yang pernah dibuat</div>
        </div>
        <a href="{{ route('rekomendasi.index') }}" class="btn btn-primary btn-sm">+ Rekomendasi Baru</a>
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
                            <td style="font-size:12px;color:var(--text-sec);white-space:nowrap;">
                                {{ $r->created_at->format('d M Y H:i') }}
                            </td>
                            <td>{{ number_format($r->bod_input, 1) }}</td>
                            <td>{{ number_format($r->cod_input, 1) }}</td>
                            <td>{{ number_format($r->tss_input, 1) }}</td>
                            <td>
                                <span class="badge badge-green">{{ $r->rekomendasi_utama }}</span>
                            </td>
                            <td>
                                @if (is_array($r->hasil_rekomendasi) && count($r->hasil_rekomendasi) > 0)
                                    <div style="display:flex;flex-direction:column;gap:2px;">
                                        @foreach (array_slice($r->hasil_rekomendasi, 0, 3) as $idx => $item)
                                            <div style="font-size:11px;color:var(--text-sec);">
                                                <strong style="color:var(--text-primary);">#{{ $idx + 1 }}</strong>
                                                {{ $item['singkat'] ?? $item['teknologi'] }}
                                                <span
                                                    style="color:var(--text-ter);">({{ number_format($item['skor'], 3) }})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="color:var(--text-ter);">—</span>
                                @endif
                            </td>
                            <td>{{ number_format($r->skor_utama, 4) }}</td>
                            <td>
                                <span
                                    style="color:{{ ($r->response_time_ms ?? 0) < 3000 ? 'var(--green-med)' : 'var(--yellow)' }};font-weight:500;">
                                    {{ $r->response_time_ms }} ms
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('riwayat.destroy', $r->id) }}" method="POST" class="form-del">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-del-trigger"
                                        style="background:#dc2626;color:#fff;border:1px solid #dc2626;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:14px;font-size:13px;color:var(--text-sec);">
            {{ $riwayat->links() }}
        </div>
    @else
        <div class="card" style="text-align:center;padding:60px 40px;">
            <div style="font-size:42px;margin-bottom:16px;">📋</div>
            <div style="font-size:16px;font-weight:600;margin-bottom:6px;">Belum ada riwayat</div>
            <p style="font-size:13px;color:var(--text-sec);margin-bottom:20px;">
                Mulai gunakan sistem rekomendasi untuk mendapatkan saran teknologi pengolahan limbah.
            </p>
            <a href="{{ route('rekomendasi.index') }}" class="btn btn-primary">Mulai Rekomendasi</a>
        </div>
    @endif

@endsection
