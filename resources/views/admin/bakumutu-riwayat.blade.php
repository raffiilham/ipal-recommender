@extends('admin.layout')
@section('title', 'Riwayat Cek Baku Mutu')

@push('styles')
    <style>
        .wrap {
            max-width: 100%;
            margin: 0 auto;
            padding: 32px 24px;
        }

        .table-scroll {
            overflow-x: auto;
        }

        .info-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9998;
            align-items: center;
            justify-content: center;
        }

        .info-modal-overlay.open {
            display: flex;
        }

        .info-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .4);
            backdrop-filter: blur(2px);
        }

        .info-modal-box {
            position: relative;
            background: #fff;
            border-radius: var(--r-lg);
            padding: 24px 28px;
            width: 100%;
            max-width: 1140px;
            margin: 0 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, .15);
            max-height: 85vh;
            overflow-y: auto;
        }

        .info-modal-body {
            display: flex;
            gap: 24px;
            align-items: flex-start;
        }

        .info-modal-col-left,
        .info-modal-col-right {
            flex: 1;
            min-width: 0;
        }

        .info-modal-col-right {
            border-left: 1px solid var(--border);
            padding-left: 24px;
        }

        @media (max-width: 760px) {
            .info-modal-body {
                flex-direction: column;
                gap: 16px;
            }

            .info-modal-col-left {
                order: 2;
            }

            .info-modal-col-right {
                order: 1;
                border-left: none;
                padding-left: 0;
                border-bottom: 1px solid var(--border);
                padding-bottom: 16px;
            }
        }

        .info-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 4px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .info-modal-title {
            font-size: 15px;
            font-weight: 600;
        }

        .info-modal-sub {
            font-size: 12px;
            color: var(--text-sec);
            margin-bottom: 16px;
        }

        .info-modal-close {
            background: transparent;
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 16px;
            color: var(--text-sec);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-modal-close:hover {
            background: var(--bg-secondary);
        }

        .rek-item {
            border: 1px solid #fca5a5;
            border-radius: var(--r-md);
            padding: 14px 16px;
            background: #fef9f9;
            margin-bottom: 10px;
        }

        .rek-item-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .rek-item-param {
            font-weight: 600;
            font-size: 13px;
            color: #991b1b;
        }

        .rek-item-nilai {
            font-size: 12px;
            background: var(--red-light);
            color: var(--red);
            padding: 2px 10px;
            border-radius: 20px;
            border: 1px solid #fca5a5;
        }

        .rek-item-masalah {
            font-size: 12px;
            color: var(--red);
            margin-bottom: 8px;
        }

        .rek-item-solusi {
            font-size: 13px;
            color: var(--text-primary);
            line-height: 1.65;
            background: #fff;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid var(--border);
        }

        .ai-section {
            margin-top: 0;
            padding-top: 0;
        }

        .ai-section-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-sec);
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ai-narasi-box {
            display: none;
            margin-top: 10px;
        }

        .ai-narasi-box.show {
            display: block;
        }

        /* ── Executive Summary Card ── */
        .es-card {
            border: 1px solid var(--border, #e6e7e9);
            border-radius: 8px;
            overflow: hidden;
        }

        .es-header {
            background: #2d550d;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .es-header-title {
            color: #fff;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .es-header-actions {
            display: flex;
            gap: 6px;
        }

        .es-btn-regen {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 11px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            letter-spacing: .04em;
            text-transform: uppercase;
            transition: background .15s;
            font-family: inherit;
        }

        .es-btn-regen:hover {
            background: rgba(255, 255, 255, .12);
        }

        .es-btn-regen:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .es-body {
            padding: 16px;
            background: #fff;
            font-size: 13px;
            line-height: 1.75;
            color: var(--text-primary);
        }

        .es-doc-title {
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .es-section-label {
            font-weight: 700;
            font-size: 13px;
        }

        .es-list {
            padding-left: 20px;
            margin: 6px 0 10px;
        }

        .es-list li {
            margin-bottom: 4px;
            font-size: 13px;
            line-height: 1.65;
        }

        /* ── Tombol generate awal ── */
        .btn-ai {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--green);
            color: #fff;
            border: none;
            border-radius: var(--r-md);
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: background .15s;
            font-family: inherit;
        }

        .btn-ai:hover {
            background: #2d550d;
        }

        .btn-ai:disabled {
            background: #8aab5c;
            cursor: not-allowed;
        }

        .ai-error {
            font-size: 12px;
            color: var(--red);
            display: none;
            margin-top: 6px;
        }

        .btn-info {
            background: #2563eb;
            border: none;
            border-radius: var(--r-md);
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
        }

        .btn-info:hover {
            background: #1d4ed8;
        }

        .no-rek {
            text-align: center;
            padding: 20px;
            color: var(--text-sec);
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .wrap {
                padding: 20px 14px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .page-title {
                font-size: 18px;
            }

            .page-sub {
                font-size: 12px;
            }

            .table-scroll {
                overflow-x: scroll;
                -webkit-overflow-scrolling: touch;
                width: 100%;
            }

            .table-wrap {
                display: inline-block;
                min-width: 100%;
            }

            table {
                font-size: 12px;
                width: max-content;
                min-width: 1100px;
                border-collapse: collapse;
            }

            table th,
            table td {
                padding: 8px 10px;
                white-space: nowrap;
            }

            .btn-info,
            .btn-del-trigger {
                padding: 4px 8px;
                font-size: 11px;
            }
        }
    </style>
@endpush

@section('admin-content')
    <div class="wrap">

        <div class="page-header">
            <div>
                <div class="page-title">Riwayat Cek Baku Mutu</div>
                <div class="page-sub">Daftar hasil evaluasi parameter air lindi yang pernah dilakukan</div>
            </div>
            <a href="{{ route('bakumutu.index') }}" class="btn btn-primary btn-sm">+ Cek Baru</a>
        </div>

        @if ($riwayat->count())

            {{-- Fungsi helper di luar foreach --}}
            @php
                function cekSt($val, $min, $max)
                {
                    if ($val === null) {
                        return 'normal';
                    }
                    if ($min !== null && $val < $min) {
                        return 'fail';
                    }
                    if ($max !== null && $val > $max) {
                        return 'fail';
                    }
                    return 'ok';
                }
            @endphp

            <div class="table-scroll">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>pH</th>
                                <th>Conductivity</th>
                                <th>TDS</th>
                                <th>TSS</th>
                                <th>TS</th>
                                <th>NH4-N</th>
                                <th>COD</th>
                                <th>DO</th>
                                <th>Total N</th>
                                <th>PO4-P</th>
                                <th>Alkalinity</th>
                                <th>NO2-N</th>
                                <th>NO3-N</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($riwayat as $r)
                                @php
                                    $checks = [
                                        'ph' => cekSt($r->ph, 6, 9),
                                        'conductivity' => 'monitor',
                                        'tds' => cekSt($r->tds, null, 2000),
                                        'tss' => cekSt($r->tss, null, 100),
                                        'ts' => 'monitor',
                                        'nh4_n' => cekSt($r->nh4_n, null, 75),
                                        'cod' => cekSt($r->cod, null, 300),
                                        'dissolved_oxygen' => cekSt($r->dissolved_oxygen, 2, null),
                                        'total_nitrogen' => cekSt($r->total_nitrogen, null, 60),
                                        'po4_p' => cekSt($r->po4_p, null, 2),
                                        'alkalinity' => 'monitor',
                                        'no2_n' => cekSt($r->no2_n, null, 1),
                                        'no3_n' => cekSt($r->no3_n, null, 20),
                                    ];
                                    $warna = fn($key) => match ($checks[$key]) {
                                        'fail' => 'color:var(--red);font-weight:600;',
                                        'ok' => 'color:var(--green);',
                                        'monitor' => 'color:var(--text-sec);',
                                        default => '',
                                    };
                                    $modalId = 'modal-' . $r->id;
                                    $rekData = is_array($r->rekomendasi)
                                        ? $r->rekomendasi
                                        : json_decode($r->rekomendasi, true) ?? [];
                                @endphp

                                <tr>
                                    <td style="font-size:12px;color:var(--text-sec);white-space:nowrap;">
                                        {{ $r->created_at->format('d M Y H:i') }}</td>
                                    <td style="{{ $warna('ph') }}">{{ $r->ph !== null ? number_format($r->ph, 2) : '—' }}
                                    </td>
                                    <td style="{{ $warna('conductivity') }}">
                                        {{ $r->conductivity !== null ? number_format($r->conductivity, 2) : '—' }}</td>
                                    <td style="{{ $warna('tds') }}">{{ $r->tds !== null ? number_format($r->tds, 1) : '—' }}
                                    </td>
                                    <td style="{{ $warna('tss') }}">{{ $r->tss !== null ? number_format($r->tss, 1) : '—' }}
                                    </td>
                                    <td style="{{ $warna('ts') }}">{{ $r->ts !== null ? number_format($r->ts, 1) : '—' }}
                                    </td>
                                    <td style="{{ $warna('nh4_n') }}">
                                        {{ $r->nh4_n !== null ? number_format($r->nh4_n, 2) : '—' }}</td>
                                    <td style="{{ $warna('cod') }}">
                                        {{ $r->cod !== null ? number_format($r->cod, 1) : '—' }}</td>
                                    <td style="{{ $warna('dissolved_oxygen') }}">
                                        {{ $r->dissolved_oxygen !== null ? number_format($r->dissolved_oxygen, 2) : '—' }}
                                    </td>
                                    <td style="{{ $warna('total_nitrogen') }}">
                                        {{ $r->total_nitrogen !== null ? number_format($r->total_nitrogen, 2) : '—' }}</td>
                                    <td style="{{ $warna('po4_p') }}">
                                        {{ $r->po4_p !== null ? number_format($r->po4_p, 2) : '—' }}</td>
                                    <td style="{{ $warna('alkalinity') }}">
                                        {{ $r->alkalinity !== null ? number_format($r->alkalinity, 1) : '—' }}</td>
                                    <td style="{{ $warna('no2_n') }}">
                                        {{ $r->no2_n !== null ? number_format($r->no2_n, 3) : '—' }}</td>
                                    <td style="{{ $warna('no3_n') }}">
                                        {{ $r->no3_n !== null ? number_format($r->no3_n, 2) : '—' }}</td>
                                    <td>
                                        @if ($r->semua_memenuhi)
                                            <span class="badge badge-green" style="white-space:nowrap;">✓ Memenuhi</span>
                                        @else
                                            <span class="badge badge-red" style="white-space:nowrap;">⚠ Tidak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="display:flex;gap:6px;align-items:center;">
                                            <button type="button" class="btn-info"
                                                onclick="document.getElementById('{{ $modalId }}').classList.add('open')">
                                                ℹ Info
                                            </button>
                                            <form action="{{ route('bakumutu.destroy', $r->id) }}" method="POST"
                                                class="form-del">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-del-trigger"
                                                    style="background:#dc2626;color:#fff;border:1px solid #dc2626;">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- INFO MODAL --}}
                                <div id="{{ $modalId }}" class="info-modal-overlay">
                                    <div class="info-modal-backdrop"
                                        onclick="document.getElementById('{{ $modalId }}').classList.remove('open')">
                                    </div>
                                    <div class="info-modal-box">
                                        <div class="info-modal-head">
                                            <div class="info-modal-title">Rekomendasi Penanganan</div>
                                            <button class="info-modal-close"
                                                onclick="document.getElementById('{{ $modalId }}').classList.remove('open')">✕</button>
                                        </div>
                                        <div class="info-modal-sub">Hasil evaluasi ·
                                            {{ $r->created_at->format('d M Y H:i') }}</div>

                                        <div class="info-modal-body">

                                            {{-- KOLOM KIRI: REKOMENDASI --}}
                                            <div class="info-modal-col-left">
                                                @if (count($rekData) > 0)
                                                    @foreach ($rekData as $rek)
                                                        <div class="rek-item">
                                                            <div class="rek-item-head">
                                                                <span class="rek-item-param">⚠
                                                                    {{ $rek['parameter'] }}</span>
                                                                <span
                                                                    class="rek-item-nilai">{{ number_format((float) $rek['nilai'], 2) }}
                                                                    {{ $rek['satuan'] }}</span>
                                                            </div>
                                                            <div class="rek-item-masalah">● {{ $rek['masalah'] }}</div>
                                                            <div class="rek-item-solusi">💡 {{ $rek['rekomendasi'] }}</div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="no-rek">✅ Semua parameter memenuhi baku mutu.</div>
                                                @endif
                                            </div>

                                            {{-- KOLOM KANAN: AI EXECUTIVE SUMMARY --}}
                                            <div class="info-modal-col-right">
                                                <div class="ai-section">
                                                    {{-- Tombol generate awal (disembunyikan setelah hasil muncul) --}}
                                                    <button type="button" class="btn-ai" id="btn-ai-{{ $r->id }}"
                                                        onclick="generateNarasi({{ $r->id }}, {{ json_encode($rekData) }}, {{ $r->parameter_memenuhi }}, {{ $r->parameter_tidak }}, '{{ $r->created_at->format('d M Y H:i') }}')">
                                                        ✨ Klik untuk lihat hasil kesimpulan
                                                    </button>
                                                    <div class="ai-error" id="ai-error-{{ $r->id }}"></div>
                                                    {{-- Container executive summary card --}}
                                                    <div class="ai-narasi-box" id="ai-narasi-{{ $r->id }}"></div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

            <div style="margin-top:14px;font-size:13px;color:var(--text-sec);">{{ $riwayat->links() }}</div>
        @else
            <div class="card" style="text-align:center;padding:60px 40px;">
                <div style="font-size:36px;margin-bottom:14px;">📋</div>
                <div style="font-size:15px;font-weight:600;margin-bottom:6px;">Belum ada riwayat</div>
                <p style="font-size:13px;color:var(--text-sec);margin-bottom:20px;">
                    Mulai lakukan pengecekan baku mutu air lindi untuk melihat riwayat di sini.
                </p>
                <a href="{{ route('bakumutu.index') }}" class="btn btn-primary">Mulai Cek Baku Mutu</a>
            </div>
        @endif

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.info-modal-overlay.open').forEach(m => m.classList.remove('open'));
            }
        });

        function renderEsSkeleton(id) {
            return `
                <div class="es-card">
                    <div class="es-header">
                        <span class="es-header-title">✨ Kesimpulan</span>
                    </div>
                    <div class="es-body">
                        <p style="color:var(--text-sec);font-size:13px;">⏳ Sedang menganalisis data...</p>
                    </div>
                </div>`;
        }

        function renderEsCard(id, data) {
            // Bagian PARAMETER BERMASALAH
            let bermasalahHtml = '';
            if (data.parameter_bermasalah && data.parameter_bermasalah.length > 0) {
                const items = data.parameter_bermasalah
                    .map(p => `<li>${p}</li>`)
                    .join('');
                bermasalahHtml = `
                    <p><span class="es-section-label">PARAMETER BERMASALAH:</span></p>
                    <ul class="es-list">${items}</ul>`;
            }

            // Bagian REKOMENDASI STRATEGIS
            let rekomendasiHtml = '';
            if (data.rekomendasi && data.rekomendasi.length > 0) {
                const items = data.rekomendasi
                    .map(r => `<li>${r}</li>`)
                    .join('');
                rekomendasiHtml = `
                    <p><span class="es-section-label">REKOMENDASI STRATEGIS:</span></p>
                    <ul class="es-list">${items}</ul>`;
            }

            return `
                <div class="es-card">
                    <div class="es-header">
                        <span class="es-header-title">✨ Hasil Kesimpulan</span>
                        <div class="es-header-actions">
                            <button class="es-btn-regen" id="btn-regen-${id}"
                                onclick="regenNarasi(${id})">
                                ↺ REGENERATE
                            </button>
                        </div>
                    </div>
                    <div class="es-body">
                        <p class="es-doc-title">Hasil Kesimpulan</p>
                        <p><span class="es-section-label">KESIMPULAN:</span> ${data.kesimpulan}</p>
                        ${bermasalahHtml}
                        ${rekomendasiHtml}
                    </div>
                </div>`;
        }

        // Simpan parameter per ID untuk tombol Regenerate
        const _narasiParams = {};

        async function generateNarasi(id, rekomendasi, memenuhi, tidak, tanggal) {
            // Simpan params untuk regenerate
            _narasiParams[id] = {
                rekomendasi,
                memenuhi,
                tidak,
                tanggal
            };

            const btn = document.getElementById('btn-ai-' + id);
            const error = document.getElementById('ai-error-' + id);
            const box = document.getElementById('ai-narasi-' + id);

            // Sembunyikan tombol awal, tampilkan skeleton
            if (btn) btn.style.display = 'none';
            error.style.display = 'none';
            box.innerHTML = renderEsSkeleton(id);
            box.classList.add('show');

            await _fetchNarasi(id, rekomendasi, memenuhi, tidak, tanggal);
        }

        async function regenNarasi(id) {
            const p = _narasiParams[id];
            if (!p) return;

            const regenBtn = document.getElementById('btn-regen-' + id);
            const error = document.getElementById('ai-error-' + id);
            const box = document.getElementById('ai-narasi-' + id);

            if (regenBtn) {
                regenBtn.disabled = true;
                regenBtn.textContent = '⏳ Menganalisis...';
            }
            error.style.display = 'none';

            await _fetchNarasi(id, p.rekomendasi, p.memenuhi, p.tidak, p.tanggal);
        }

        async function _fetchNarasi(id, rekomendasi, memenuhi, tidak, tanggal) {
            const error = document.getElementById('ai-error-' + id);
            const box = document.getElementById('ai-narasi-' + id);

            try {
                const res = await fetch('{{ route('bakumutu.narasi') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        rekomendasi,
                        memenuhi,
                        tidak_memenuhi: tidak,
                        tanggal
                    }),
                });

                const data = await res.json();

                if (data.error) {
                    box.classList.remove('show');
                    box.innerHTML = '';
                    error.textContent = '❌ ' + data.error;
                    error.style.display = 'block';
                    // Tampilkan kembali tombol awal jika belum ada card
                    const btn = document.getElementById('btn-ai-' + id);
                    if (btn) btn.style.display = 'inline-flex';
                    return;
                }

                // Fallback: plain text (JSON gagal di-parse di controller)
                // Fallback: plain text
                if (data.format === 'plain') {
                    // Coba parse dulu — mungkin backend kirim JSON mentah sebagai string
                    try {
                        const jsonMatch = data.narasi.match(/\{[\s\S]*\}/m);
                        if (jsonMatch) {
                            const parsed = JSON.parse(jsonMatch[0]);
                            if (parsed.kesimpulan) {
                                box.innerHTML = renderEsCard(id, parsed);
                                box.classList.add('show');
                                return;
                            }
                        }
                    } catch (e) {
                        /* bukan JSON, lanjut ke plain */
                    }

                    // Benar-benar plain text
                    box.innerHTML = `
        <div class="es-card">
            <div class="es-header">
                <span class="es-header-title">✨ AI Executive Summary</span>
                <div class="es-header-actions">
                    <button class="es-btn-regen" id="btn-regen-${id}" onclick="regenNarasi(${id})">↺ REGENERATE</button>
                </div>
            </div>
            <div class="es-body">
                <p>${data.narasi}</p>
            </div>
        </div>`;
                    box.classList.add('show');
                    return;
                }

                // Structured response
                box.innerHTML = renderEsCard(id, data);
                box.classList.add('show');

            } catch (e) {
                box.classList.remove('show');
                box.innerHTML = '';
                error.textContent = '❌ Gagal terhubung ke server.';
                error.style.display = 'block';
                const btn = document.getElementById('btn-ai-' + id);
                if (btn) btn.style.display = 'inline-flex';
            }
        }
    </script>
@endpush
