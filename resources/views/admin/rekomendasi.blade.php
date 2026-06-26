@extends('admin.layout')
@section('title', 'Rekomendasi Teknologi')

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

        .result-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .result-card {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 18px;
            position: relative;
            transition: box-shadow .2s;
        }

        .result-card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, .08);
        }

        .result-card.rank-1 {
            border-color: var(--green-med);
            border-width: 1.5px;
        }

        .rank-pip {
            position: absolute;
            top: -11px;
            left: 14px;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            letter-spacing: .3px;
            text-transform: uppercase;
        }

        .pip-1 {
            background: var(--green);
            color: #fff;
        }

        .pip-2,
        .pip-3 {
            background: var(--bg-secondary);
            color: var(--text-sec);
            border: 1px solid var(--border);
        }

        .result-name {
            font-size: 13px;
            font-weight: 700;
            margin: 10px 0 3px;
        }

        .result-score {
            font-size: 12px;
            color: var(--text-sec);
            margin-bottom: 10px;
        }

        .score-track {
            height: 5px;
            background: var(--bg-secondary);
            border-radius: 3px;
            overflow: hidden;
        }

        .score-fill {
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(90deg, var(--green-med), var(--green));
        }

        .result-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 12px;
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
    </style>
@endpush

@section('admin-content')

    {{-- HERO --}}
    <div class="hero">
        <div class="hero-badge">✦ Sistem Rekomendasi IBCF-kNN</div>
        <h1>Rekomendasi Teknologi Pengolahan Limbah</h1>
        <p>Masukkan parameter karakteristik limbah untuk mendapatkan rekomendasi teknologi terbaik berdasarkan data historis
            instalasi pengolahan air limbah (WWTP).</p>
    </div>

    {{-- FORM INPUT --}}
    <div class="card">
        <div class="card-title">
            <span class="dot dot-green"></span>
            Parameter Karakteristik Limbah
        </div>

        <form action="{{ route('rekomendasi.proses') }}" method="POST" id="form-rek">
            @csrf

            <div class="section-label">Parameter Wajib</div>
            <div class="form-grid3" style="margin-bottom:16px;">
                <div class="form-group">
                    <label class="form-label">BOD Influent (mg/L)</label>
                    <input class="form-control {{ $errors->has('bod_input') ? 'is-invalid' : '' }}" type="number"
                        step="0.01" min="0" name="bod_input"
                        value="{{ old('bod_input', $input['bod_input'] ?? '') }}" placeholder="mis. 250" required>
                    <span class="form-hint">Baku mutu efluen max: 30 mg/L</span>
                </div>
                <div class="form-group">
                    <label class="form-label">COD Influent (mg/L)</label>
                    <input class="form-control {{ $errors->has('cod_input') ? 'is-invalid' : '' }}" type="number"
                        step="0.01" min="0" name="cod_input"
                        value="{{ old('cod_input', $input['cod_input'] ?? '') }}" placeholder="mis. 500" required>
                    <span class="form-hint">Baku mutu efluen max: 100 mg/L</span>
                </div>
                <div class="form-group">
                    <label class="form-label">TSS Influent (mg/L)</label>
                    <input class="form-control {{ $errors->has('tss_input') ? 'is-invalid' : '' }}" type="number"
                        step="0.01" min="0" name="tss_input"
                        value="{{ old('tss_input', $input['tss_input'] ?? '') }}" placeholder="mis. 300" required>
                    <span class="form-hint">Baku mutu efluen max: 100 mg/L</span>
                </div>
            </div>

            <div class="section-label">Parameter Tambahan (Opsional)</div>
            <div class="form-grid2" style="margin-bottom:18px;">
                <div class="form-group">
                    <label class="form-label">pH</label>
                    <input class="form-control" type="number" step="0.1" min="0" max="14" name="ph"
                        value="{{ old('ph', $input['ph'] ?? '') }}" placeholder="mis. 7.0">
                    <span class="form-hint">Rentang normal: 6–9</span>
                </div>
                <div class="form-group">
                    <label class="form-label">Debit (m³/hari)</label>
                    <input class="form-control" type="number" step="0.01" min="0" name="debit"
                        value="{{ old('debit', $input['debit'] ?? '') }}" placeholder="mis. 100">
                    <span class="form-hint">Volume limbah per hari</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full" id="btn-submit">
                Dapatkan Rekomendasi
            </button>
        </form>
    </div>

    {{-- HASIL --}}
    @isset($hasil)
        @if (count($hasil) > 0)
            <div class="card">
                <div class="card-title">
                    <span class="dot dot-green"></span>
                    Hasil Rekomendasi Teknologi (Top-{{ count($hasil) }})
                </div>

                <div class="result-grid">
                    @foreach ($hasil as $i => $item)
                        @php
                            $rank = $i + 1;
                            $pct = min(100, round(($item['skor'] / 5) * 100));
                        @endphp
                        <div class="result-card {{ $rank === 1 ? 'rank-1' : '' }}">
                            <span class="rank-pip pip-{{ $rank }}">
                                {{ $rank === 1 ? '★ Terbaik' : '#' . $rank }}
                            </span>
                            <div class="result-name">{{ $item['teknologi'] }}</div>
                            <div class="result-score">Skor IBCF: {{ number_format($item['skor'], 4) }}</div>
                            <div class="score-track">
                                <div class="score-fill" style="width:{{ $pct }}%"></div>
                            </div>
                            <div class="result-tags">
                                @if (!empty($item['tingkat']))
                                    <span class="badge badge-green">{{ $item['tingkat'] }}</span>
                                @endif
                                @if (!empty($item['biaya']))
                                    <span class="badge badge-gray">Biaya {{ $item['biaya'] }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="border-top:1px solid var(--border);margin:18px 0;"></div>

                <div class="metrics-grid">
                    <div class="metric-box">
                        <div class="metric-label">Teknologi Terpilih</div>
                        <div class="metric-val" style="font-size:14px;line-height:1.4;">{{ $hasil[0]['teknologi'] }}</div>
                        <div class="metric-sub">Rekomendasi utama (rank #1)</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-label">Skor Prediksi</div>
                        <div class="metric-val">{{ number_format($hasil[0]['skor'], 4) }}</div>
                        <div class="metric-sub">dari skala 5.0000</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-label">Response Time</div>
                        <div class="metric-val">{{ $responseTime }} <span style="font-size:14px;font-weight:400;">ms</span>
                        </div>
                        <div class="metric-sub">
                            {{ $responseTime < 3000 ? '✓ Di bawah batas 3 detik' : '⚠ Melebihi target 3 detik' }}
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card" style="text-align:center;padding:40px;">
                <p style="color:var(--text-sec);">Tidak ada rekomendasi untuk parameter ini.</p>
            </div>
        @endif
    @endisset

@endsection

@push('scripts')
    <script>
        document.getElementById('form-rek').addEventListener('submit', function() {
            var btn = document.getElementById('btn-submit');
            btn.disabled = true;
            btn.textContent = 'Memproses...';
        });
    </script>
@endpush
