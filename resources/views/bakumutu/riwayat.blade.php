@extends('layouts.app')
@section('title', 'Riwayat Cek Baku Mutu')

@push('styles')
    <style>
        .wrap {
            max-width: 100%;
            margin: 0 auto;
            padding: 32px 24px;
        }

        .table-scroll {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
        }

        .table-scroll .table-wrap {
            border: none;
            border-radius: 0;
            overflow: visible;
        }

        .table-scroll table {
            width: max-content;
            min-width: 100%;
        }

        @media (max-width: 760px) {
            .wrap {
                padding: 24px 16px;
            }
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
            /* dilebarkan dari 980px */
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
            margin-top: 18px;
            /* ganti jadi 0 */
            border-top: 1px solid var(--border);
            /* hapus baris ini */
            padding-top: 16px;
            /* ganti jadi 0 */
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
            background: var(--bg-secondary);
            border-radius: var(--r-md);
            padding: 14px 16px;
            font-size: 14px;
            color: var(--text-primary);
            line-height: 1.7;
            display: none;
            margin-top: 10px;
        }

        .ai-narasi-box.show {
            display: block;
        }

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
    </style>
@endpush

@section('content')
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

                                            {{-- KOLOM KANAN: AI NARASI --}}
                                            <div class="info-modal-col-right">
                                                <div class="ai-section">
                                                    <div class="ai-section-title">
                                                        <svg width="14" height="14" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z" />
                                                            <path d="M12 6v6l4 2" />
                                                        </svg>
                                                        Kesimpulan dari AI :
                                                    </div>
                                                    <button type="button" class="btn-ai" id="btn-ai-{{ $r->id }}"
                                                        onclick="generateNarasi({{ $r->id }}, {{ json_encode($rekData) }}, {{ $r->parameter_memenuhi }}, {{ $r->parameter_tidak }}, '{{ $r->created_at->format('d M Y H:i') }}')">
                                                        ✨ Klik untuk lihat solusi dari AI
                                                    </button>
                                                    <div class="ai-error" id="ai-error-{{ $r->id }}"></div>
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

        async function generateNarasi(id, rekomendasi, memenuhi, tidak, tanggal) {
            const btn = document.getElementById('btn-ai-' + id);
            const error = document.getElementById('ai-error-' + id);
            const box = document.getElementById('ai-narasi-' + id);

            btn.disabled = true;
            btn.textContent = '⏳ Menganalisis...';
            error.style.display = 'none';
            box.classList.remove('show');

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
                    error.textContent = '❌ ' + data.error;
                    error.style.display = 'block';
                } else {
                    box.textContent = data.narasi;
                    box.classList.add('show');
                    btn.textContent = '✨ Perbarui Narasi';
                }
            } catch (e) {
                error.textContent = '❌ Gagal terhubung ke server.';
                error.style.display = 'block';
            } finally {
                btn.disabled = false;
            }
        }
    </script>
@endpush
