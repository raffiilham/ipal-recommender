@extends('admin.layout')
@section('title', 'Cek Baku Mutu Air Lindi')

@push('styles')
    <style>
        .hero {
            text-align: center;
            margin-bottom: 30px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--green-light);
            color: var(--green-dark);
            font-size: 11px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 14px;
            letter-spacing: .3px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -.3px;
            margin-bottom: 8px;
        }

        .hero p {
            font-size: 14px;
            color: var(--text-sec);
            max-width: 480px;
            margin: 0 auto;
            line-height: 1.65;
        }

        .section-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-ter);
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 10px;
        }

        .status-box {
            text-align: center;
            padding: 36px 24px;
            border-radius: var(--r-lg);
            margin-bottom: 20px;
        }

        .status-box.ok {
            background: var(--green-light);
            border: 1px solid #c6e09a;
        }

        .status-box.err {
            background: var(--red-light);
            border: 1px solid #fca5a5;
        }

        .status-icon {
            font-size: 48px;
            margin-bottom: 14px;
        }

        .status-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .status-title.ok {
            color: var(--green-dark);
        }

        .status-title.err {
            color: #991b1b;
        }

        .status-desc {
            font-size: 13px;
            max-width: 400px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .status-desc.ok {
            color: var(--green);
        }

        .status-desc.err {
            color: var(--red);
        }

        .rek-card {
            border: 1px solid #fca5a5;
            border-radius: var(--r-md);
            padding: 16px;
            background: #fef9f9;
            margin-bottom: 10px;
        }

        .rek-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .rek-param {
            font-weight: 600;
            font-size: 14px;
            color: #991b1b;
        }

        .rek-nilai {
            font-size: 12px;
            background: var(--red-light);
            color: var(--red);
            padding: 2px 10px;
            border-radius: 20px;
            border: 1px solid #fca5a5;
        }

        .rek-masalah {
            font-size: 12px;
            color: var(--red);
            margin-bottom: 8px;
        }

        .rek-solusi {
            font-size: 13px;
            color: var(--text-primary);
            line-height: 1.65;
            background: #fff;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid var(--border);
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }

        .metric-box {
            background: var(--bg-secondary);
            border-radius: var(--r-md);
            padding: 14px 16px;
        }

        .metric-label {
            font-size: 11px;
            color: var(--text-sec);
            margin-bottom: 4px;
            font-weight: 500;
        }

        .metric-val {
            font-size: 20px;
            font-weight: 700;
        }

        .metric-sub {
            font-size: 11px;
            color: var(--green-med);
            margin-top: 3px;
        }

        @media (max-width: 640px) {

            .form-grid3,
            .metrics-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
@endpush

@section('admin-content')
    <div style="padding:24px 28px;">

        {{-- HERO --}}
        <div class="hero">
            <div class="hero-badge">✦ Evaluasi Kualitas Air Lindi — TPA Supit Urang</div>
            <h1>Pengecekan Baku Mutu Air Lindi</h1>
            <p>Masukkan hasil pengukuran 13 parameter air lindi untuk dievaluasi apakah sudah memenuhi baku mutu sesuai
                Permen LHK No. 59 Tahun 2016.</p>
        </div>

        {{-- FORM --}}
        <div class="card">
            <div class="card-title">
                <span class="dot dot-green"></span>
                Input Parameter Hasil Uji LTP
            </div>

            <div
                style="background:var(--bg-secondary);border-radius:var(--r-md);padding:10px 14px;font-size:12px;color:var(--text-sec);margin-bottom:20px;">
                💡 Parameter yang tidak diisi akan dilewati dari evaluasi. Isi minimal parameter yang tersedia dari hasil
                uji laboratorium.
            </div>

            <form action="{{ route('bakumutu.proses') }}" method="POST" id="form-baku">
                @csrf

                <div class="card-title">Parameter Fisika</div>
                <div class="form-grid3" style="margin-bottom:6px;">
                    <div class="form-group">
                        <label class="form-label">pH <span style="color:var(--text-ter);font-size:10px;">(6 –
                                9)</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" max="14"
                            name="ph" value="{{ old('ph') }}" placeholder="contoh. 8.5">
                        <span class="form-hint">Baku mutu: 6 – 9</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Conductivity <span
                                style="color:var(--text-ter);font-size:10px;">ms/m</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="conductivity"
                            value="{{ old('conductivity') }}" placeholder="contoh. 4.5">
                        <span class="form-hint">Monitoring (tidak ada batas)</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">TDS <span
                                style="color:var(--text-ter);font-size:10px;">mg/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="tds"
                            value="{{ old('tds') }}" placeholder="contoh. 1500">
                        <span class="form-hint">Baku mutu: maks 2000 mg/L</span>
                    </div>
                </div>
                <div class="form-grid3" style="margin-bottom:20px;">
                    <div class="form-group">
                        <label class="form-label">TSS <span
                                style="color:var(--text-ter);font-size:10px;">mg/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="tss"
                            value="{{ old('tss') }}" placeholder="contoh. 80">
                        <span class="form-hint">Baku mutu: maks 100 mg/L</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">TS <span style="color:var(--text-ter);font-size:10px;">mg/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="ts"
                            value="{{ old('ts') }}" placeholder="contoh. 1800">
                        <span class="form-hint">Monitoring (tidak ada batas)</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Dissolved Oxygen <span
                                style="color:var(--text-ter);font-size:10px;">mg/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="dissolved_oxygen"
                            value="{{ old('dissolved_oxygen') }}" placeholder="contoh. 3.5">
                        <span class="form-hint">Baku mutu: min 2 mg/L</span>
                    </div>
                </div>

                <div class="card-title">Parameter Kimia</div>
                <div class="form-grid3" style="margin-bottom:6px;">
                    <div class="form-group">
                        <label class="form-label">COD <span
                                style="color:var(--text-ter);font-size:10px;">mg/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="cod"
                            value="{{ old('cod') }}" placeholder="contoh. 250">
                        <span class="form-hint">Baku mutu: maks 300 mg/L</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NH4-N <span
                                style="color:var(--text-ter);font-size:10px;">mg/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="nh4_n"
                            value="{{ old('nh4_n') }}" placeholder="contoh. 50">
                        <span class="form-hint">Baku mutu: maks 75 mg/L</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Total Nitrogen <span
                                style="color:var(--text-ter);font-size:10px;">mg/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="total_nitrogen"
                            value="{{ old('total_nitrogen') }}" placeholder="contoh. 40">
                        <span class="form-hint">Baku mutu: maks 60 mg/L</span>
                    </div>
                </div>
                <div class="form-grid3" style="margin-bottom:6px;">
                    <div class="form-group">
                        <label class="form-label">PO4-P <span
                                style="color:var(--text-ter);font-size:10px;">mg/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="po4_p"
                            value="{{ old('po4_p') }}" placeholder="contoh. 1.5">
                        <span class="form-hint">Baku mutu: maks 2 mg/L</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alkalinity <span style="color:var(--text-ter);font-size:10px;">mg
                                CaCO3/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="alkalinity"
                            value="{{ old('alkalinity') }}" placeholder="contoh. 1200">
                        <span class="form-hint">Monitoring (tidak ada batas)</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NO2-N <span
                                style="color:var(--text-ter);font-size:10px;">mg/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="no2_n"
                            value="{{ old('no2_n') }}" placeholder="contoh. 0.5">
                        <span class="form-hint">Baku mutu: maks 1 mg/L</span>
                    </div>
                </div>
                <div class="form-grid3" style="margin-bottom:20px;">
                    <div class="form-group">
                        <label class="form-label">NO3-N <span
                                style="color:var(--text-ter);font-size:10px;">mg/L</span></label>
                        <input class="form-control" type="number" step="0.01" min="0" name="no3_n"
                            value="{{ old('no3_n') }}" placeholder="contoh. 15">
                        <span class="form-hint">Baku mutu: maks 20 mg/L</span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-full" id="btn-submit">
                    Evaluasi Baku Mutu
                </button>
            </form>
        </div>

        {{-- HASIL --}}
        @isset($hasilEvaluasi)
            <div class="card">
                <div class="card-title">
                    <span class="dot dot-green"></span>
                    Hasil Evaluasi Baku Mutu
                </div>

                {{-- STATUS UTAMA --}}
                <div class="status-box {{ $semuaMemenuhi ? 'ok' : 'err' }}">
                    <div class="status-icon">{{ $semuaMemenuhi ? '✅' : '❌' }}</div>
                    <div class="status-title {{ $semuaMemenuhi ? 'ok' : 'err' }}">
                        {{ $semuaMemenuhi ? 'Memenuhi Baku Mutu' : 'Tidak Memenuhi Baku Mutu' }}
                    </div>
                    <div class="status-desc {{ $semuaMemenuhi ? 'ok' : 'err' }}">
                        @if ($semuaMemenuhi)
                            Seluruh parameter air lindi yang diuji telah memenuhi standar baku mutu sesuai Permen LHK No. 59
                            Tahun 2016.
                        @else
                            Terdapat <strong>{{ $tidakMemenuhi }} parameter</strong> yang belum memenuhi standar. Lihat
                            rekomendasi penanganan di bawah.
                        @endif
                    </div>
                </div>

                {{-- REKOMENDASI --}}
                @if (!$semuaMemenuhi && count($rekomendasi) > 0)
                    <div class="card-title">
                        <span class="dot dot-green"></span>
                        Rekomendasi Penanganan
                    </div>
                    @foreach ($rekomendasi as $rek)
                        <div class="rek-card">
                            <div class="rek-head">
                                <span class="rek-param">⚠ {{ $rek['parameter'] }}</span>
                                <span class="rek-nilai">{{ number_format($rek['nilai'], 2) }} {{ $rek['satuan'] }}</span>
                            </div>
                            <div class="rek-masalah">{{ $rek['masalah'] }}</div>
                            <div class="rek-solusi">{{ $rek['rekomendasi'] }}</div>
                        </div>
                    @endforeach
                @endif

                <hr style="border:none;border-top:1px solid var(--border);margin:18px 0;">

                {{-- METRICS --}}
                <div class="metrics-grid">
                    <div class="metric-box">
                        <div class="metric-label">Parameter Memenuhi</div>
                        <div class="metric-val" style="color:var(--green);">{{ $memenuhi }}</div>
                        <div class="metric-sub">dari parameter yang diisi</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-label">Tidak Memenuhi</div>
                        <div class="metric-val" style="color:{{ $tidakMemenuhi > 0 ? 'var(--red)' : 'var(--green)' }};">
                            {{ $tidakMemenuhi }}</div>
                        <div class="metric-sub">{{ $tidakMemenuhi > 0 ? 'perlu penanganan' : 'semua aman' }}</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-label">Acuan Baku Mutu</div>
                        <div class="metric-val" style="font-size:13px;line-height:1.4;margin-top:4px;">Permen LHK</div>
                        <div class="metric-sub">No. 59 Tahun 2016</div>
                    </div>
                </div>
            </div>
        @endisset

    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('form-baku').addEventListener('submit', function() {
            var btn = document.getElementById('btn-submit');
            btn.disabled = true;
            btn.textContent = 'Mengevaluasi...';
        });
    </script>
@endpush
