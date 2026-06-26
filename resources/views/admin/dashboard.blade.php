@extends('admin.layout')
@section('title', 'Dashboard Admin')

@push('styles')
    <style>
        .dash-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .dash-card {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
        }

        .dash-head {
            padding: 16px 20px 12px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dash-head-title {
            font-size: 14px;
            font-weight: 600;
        }

        .dash-head-sub {
            font-size: 12px;
            color: var(--text-sec);
            margin-top: 2px;
        }

        .dash-kpi {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: flex-end;
            gap: 10px;
        }

        .kpi-num {
            font-size: 38px;
            font-weight: 700;
            line-height: 1;
            color: var(--green);
        }

        .kpi-desc {
            font-size: 13px;
            color: var(--text-sec);
            padding-bottom: 4px;
        }

        .dash-chart {
            padding: 16px 20px 10px;
        }

        .chart-wrap {
            position: relative;
            height: 160px;
        }

        .insight-box {
            margin: 10px 20px 14px;
            background: var(--bg-secondary);
            border-left: 3px solid var(--green);
            border-radius: 0 var(--r-md) var(--r-md) 0;
            padding: 8px 12px;
            font-size: 12px;
            color: var(--text-sec);
            line-height: 1.5;
        }

        .insight-box.red {
            border-left-color: var(--red);
        }

        .insight-box strong {
            color: var(--text-primary);
        }

        /* DONUT LAYOUT */
        .donut-layout {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 16px 20px 10px;
        }

        .donut-wrap {
            position: relative;
            width: 160px;
            height: 160px;
            flex-shrink: 0;
        }

        .donut-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .donut-center-num {
            font-size: 26px;
            font-weight: 700;
            line-height: 1;
        }

        .donut-center-label {
            font-size: 11px;
            color: var(--text-sec);
            margin-top: 2px;
        }

        .donut-stats {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .donut-stat {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .donut-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .donut-info {
            flex: 1;
        }

        .donut-label {
            font-size: 12px;
            color: var(--text-sec);
        }

        .donut-val {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
        }

        .donut-pct {
            font-size: 11px;
            font-weight: 500;
            padding: 1px 7px;
            border-radius: 20px;
        }

        .pct-green {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .pct-red {
            background: #fef2f2;
            color: var(--red);
        }

        .retrain-bar {
            background: var(--green-light);
            border: 1px solid #c6e09a;
            border-radius: var(--r-md);
            padding: 11px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 16px;
        }

        @media (max-width: 900px) {
            .dash-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('admin-content')

    <div class="page-header">
        <div>
            <div class="page-title">Dashboard Admin</div>
            <div class="page-sub">Grafik aktivitas sistem 30 hari terakhir</div>
        </div>
        <span style="font-size:12px;color:var(--text-ter);">{{ now()->format('d M Y, H:i') }}</span>
    </div>

    @php
        // Insight rekomendasi
        $maxRek = max(array_merge($dataRek, [0]));
        $maxRekIdx = $maxRek > 0 ? array_search($maxRek, $dataRek) : null;
        $maxRekDate = $maxRekIdx !== null ? $labels[$maxRekIdx] : null;

        // Insight baku mutu
        $totalBM = $stats['total_baku_mutu'];
        $pctOk = $totalBM > 0 ? round(($stats['baku_mutu_ok'] / $totalBM) * 100) : 0;
        $pctFail = $totalBM > 0 ? round(($stats['baku_mutu_fail'] / $totalBM) * 100) : 0;
    @endphp

    <div class="dash-grid">

        {{-- ── KARTU REKOMENDASI ─────────────────────────── --}}
        <div class="dash-card">
            <div class="dash-head">
                <div>
                    <div class="dash-head-title">Rekomendasi Teknologi</div>
                    <div class="dash-head-sub">Tren permintaan 30 hari terakhir</div>
                </div>
                <a href="{{ route('rekomendasi.index') }}"
                    style="font-size:12px;color:var(--green);text-decoration:none;white-space:nowrap;">
                    Buat Baru →
                </a>
            </div>

            {{-- KPI --}}
            <div class="dash-kpi">
                <div class="kpi-num">{{ $stats['total_rekomendasi'] }}</div>
                <div class="kpi-desc">total permintaan rekomendasi</div>
            </div>

            {{-- Area Chart --}}
            <div class="dash-chart">
                <div class="chart-wrap">
                    <canvas id="chartRekomendasi"></canvas>
                </div>
            </div>

            {{-- Insight --}}
            <div class="insight-box">
                @if ($maxRekDate && $maxRek > 0)
                    📈 Puncak permintaan terjadi pada <strong>{{ $maxRekDate }}</strong>
                    dengan <strong>{{ $maxRek }} rekomendasi</strong>.
                @else
                    📋 Belum ada permintaan rekomendasi dalam 30 hari terakhir.
                @endif
            </div>
        </div>

        {{-- ── KARTU BAKU MUTU ───────────────────────────── --}}
        <div class="dash-card">
            <div class="dash-head">
                <div>
                    <div class="dash-head-title">Evaluasi Baku Mutu</div>
                    <div class="dash-head-sub">Proporsi Hasil Evaluasi Admin dan Staff</div>
                </div>
                <a href="{{ route('bakumutu.index') }}"
                    style="font-size:12px;color:var(--green);text-decoration:none;white-space:nowrap;">
                    Cek Baru →
                </a>
            </div>

            {{-- Donut + Stats --}}
            <div class="donut-layout">
                {{-- Donut Chart --}}
                <div class="donut-wrap">
                    <canvas id="chartBakuMutu"></canvas>
                    <div class="donut-center">
                        <div class="donut-center-num">{{ $totalBM }}</div>
                        <div class="donut-center-label">Total<br>Evaluasi</div>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="donut-stats">
                    <div class="donut-stat">
                        <div class="donut-dot" style="background:rgb(59,109,17);"></div>
                        <div class="donut-info">
                            <div class="donut-label">Memenuhi Baku Mutu</div>
                            <div style="display:flex;align-items:center;gap:8px;margin-top:2px;">
                                <div class="donut-val" style="color:var(--green);">{{ $stats['baku_mutu_ok'] }}</div>
                                <span class="donut-pct pct-green">{{ $pctOk }}%</span>
                            </div>
                        </div>
                    </div>
                    <div class="donut-stat">
                        <div class="donut-dot" style="background:rgb(220,38,38);"></div>
                        <div class="donut-info">
                            <div class="donut-label">Tidak Memenuhi</div>
                            <div style="display:flex;align-items:center;gap:8px;margin-top:2px;">
                                <div class="donut-val" style="color:var(--red);">{{ $stats['baku_mutu_fail'] }}</div>
                                <span class="donut-pct pct-red">{{ $pctFail }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Insight --}}
            @if ($totalBM > 0)
                @if ($pctOk >= 70)
                    <div class="insight-box">
                        ✅ Sebagian besar hasil evaluasi (<strong>{{ $pctOk }}%</strong>) telah memenuhi baku mutu.
                    </div>
                @elseif($pctFail > $pctOk)
                    <div class="insight-box red">
                        ⚠️ Sebagian besar hasil evaluasi (<strong>{{ $pctFail }}%</strong>) belum memenuhi baku mutu.
                        Perlu penanganan segera.
                    </div>
                @else
                    <div class="insight-box">
                        📊 Hasil evaluasi cukup berimbang — <strong>{{ $pctOk }}%</strong> memenuhi dan
                        <strong>{{ $pctFail }}%</strong> tidak memenuhi.
                    </div>
                @endif
            @else
                <div class="insight-box">
                    📋 Belum ada evaluasi baku mutu dalam 30 hari terakhir.
                </div>
            @endif
        </div>

    </div>

    {{-- RETRAIN BAR --}}
    <div class="retrain-bar">
        <span style="font-size:13px;color:var(--green-dark);">
            <strong>Similarity matrix</strong>
            @if ($stats['lastCalc'])
                — terakhir dihitung {{ \Carbon\Carbon::parse($stats['lastCalc'])->diffForHumans() }}
            @else
                — belum pernah dihitung
            @endif
        </span>
        <form action="{{ route('admin.similarity.recalculate') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit"
                style="background:var(--green);color:#fff;border:none;border-radius:var(--r-md);
                   padding:6px 14px;font-size:12px;font-weight:500;cursor:pointer;">
                Hitung Ulang
            </button>
        </form>
    </div>

@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        const labels = @json($labels);
        const dataRek = @json($dataRek);
        const dataBakuOk = @json($dataBakuOk);
        const dataBakuFail = @json($dataBakuFail);

        // Label ringkas setiap 5 hari
        // Menampilkan label per minggu (setiap 7 hari) dan mengunci tanggal terbaru agar selalu tampil
        const totalData = labels.length;
        const sparseLabels = labels.map((label, index) => {
            // 1. Kunci agar tanggal terakhir (paling baru) selalu tampil
            if (index === totalData - 1) {
                return label;
            }

            // 2. Hitung mundur dari data terakhir agar jarak kelipatan 7 harinya konsisten ke belakang
            const distanceFromEnd = (totalData - 1) - index;
            if (distanceFromEnd % 4 === 0) {
                return label;
            }

            // 3. Kosongkan sisa tanggal lainnya agar tidak menumpuk
            return '';
        });

        // Cari index nilai tertinggi untuk sorot titik
        const maxVal = Math.max(...dataRek);
        const maxIdx = dataRek.indexOf(maxVal);

        // Warna titik: hijau tua untuk puncak, hijau biasa lainnya
        const pointColors = dataRek.map((v, i) =>
            i === maxIdx && v > 0 ? 'rgb(59,109,17)' : 'rgba(99,153,34,0.6)'
        );
        const pointRadius = dataRek.map((v, i) =>
            i === maxIdx && v > 0 ? 6 : (v > 0 ? 3 : 0)
        );

        // ── Area Chart Rekomendasi ──────────────────────────────
        new Chart(document.getElementById('chartRekomendasi'), {
            type: 'line',
            data: {
                labels: sparseLabels,
                datasets: [{
                    label: 'Rekomendasi',
                    data: dataRek,
                    fill: true,
                    backgroundColor: 'rgba(99,153,34,0.1)',
                    borderColor: 'rgba(99,153,34,0.8)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(99,153,34,1)', // Warna titik hijau solid
                    pointBorderColor: '#fff', // Memberi border putih tipis agar titik terlihat rapi
                    pointBorderWidth: 1,
                    pointRadius: function(context) {
                        const index = context.dataIndex;
                        const count = context.dataset.data.length;
                        // Jika data terakhir (terbaru) ukuran 6 (tebal), tanggal sebelumnya ukuran 3 (kecil)
                        return index === count - 1 ? 6 : 3;
                    },
                    pointHoverRadius: function(context) {
                        const index = context.dataIndex;
                        const count = context.dataset.data.length;
                        // Saat kursor menempel: data terbaru membesar jadi 8, data lama membesar jadi 5
                        return index === count - 1 ? 8 : 5;
                    },
                    tension: 0.4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1a1a1a',
                        titleColor: '#fff',
                        bodyColor: '#d4d4d4',
                        titleFont: {
                            size: 12,
                            weight: '600'
                        },
                        bodyFont: {
                            size: 12
                        },
                        padding: 10,
                        cornerRadius: 6,
                        callbacks: {
                            title: items => labels[items[0].dataIndex],
                            label: item => ` ${item.raw} rekomendasi`,
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            autoSkip: false, // <--- TAMBAHKAN BARIS INI
                            color: '#a0a0a0',
                            font: {
                                size: 10
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: '#f5f5f0',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#a0a0a0',
                            font: {
                                size: 10
                            },
                            stepSize: 1,
                            callback: val => Number.isInteger(val) ? val : null
                        },
                        beginAtZero: true,
                    }
                }
            }
        });

        // ── Donut Chart Baku Mutu ───────────────────────────────
        const totalBM = {{ $stats['total_baku_mutu'] }};
        const bakuOk = {{ $stats['baku_mutu_ok'] }};
        const bakuFail = {{ $stats['baku_mutu_fail'] }};

        new Chart(document.getElementById('chartBakuMutu'), {
            type: 'doughnut',
            data: {
                labels: ['Memenuhi', 'Tidak Memenuhi'],
                datasets: [{
                    data: totalBM > 0 ? [bakuOk, bakuFail] : [1, 0],
                    backgroundColor: [
                        'rgba(59, 109, 17, 0.2)',
                        'rgba(220, 38, 38, 0.2)',
                    ],
                    borderColor: [
                        'rgb(59, 109, 17)',
                        'rgb(220, 38, 38)',
                    ],
                    borderWidth: 1.5,
                    hoverOffset: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1a1a1a',
                        titleColor: '#fff',
                        bodyColor: '#d4d4d4',
                        titleFont: {
                            size: 12,
                            weight: '600'
                        },
                        bodyFont: {
                            size: 12
                        },
                        padding: 10,
                        cornerRadius: 6,
                        callbacks: {
                            label: item => {
                                if (totalBM === 0) return ' Belum ada data';
                                const pct = Math.round((item.raw / totalBM) * 100);
                                return ` ${item.raw} (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    </script>
@endpush
