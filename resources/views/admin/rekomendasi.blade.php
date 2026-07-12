@extends('admin.layout')
@section('title', 'Rekomendasi Teknologi')

@push('styles')
    <style>
        .hero {
            text-align: center;
            margin-bottom: 36px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--green-light);
            color: var(--green-dark);
            font-size: 10px;
            font-weight: 600;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 16px;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.4px;
            margin-bottom: 10px;
            color: var(--text-primary);
        }

        .hero p {
            font-size: 14px;
            color: var(--text-sec);
            max-width: 520px;
            margin: 0 auto;
            line-height: 1.7;
        }

        .section-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-ter);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .result-card {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 20px;
            position: relative;
            transition: all 0.2s ease;
        }

        .result-card:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            border-color: var(--border);
        }

        .result-card.rank-1 {
            border-color: var(--green-med);
            border-width: 2px;
            background: rgba(34, 197, 94, 0.02);
        }

        .rank-pip {
            position: absolute;
            top: -10px;
            left: 16px;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            letter-spacing: 0.3px;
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
            font-size: 14px;
            font-weight: 700;
            margin: 8px 0 4px;
            color: var(--text-primary);
        }

        .result-score {
            font-size: 12px;
            color: var(--text-sec);
            margin-bottom: 10px;
        }

        .score-track {
            height: 6px;
            background: var(--bg-secondary);
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .score-fill {
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(90deg, var(--green-med), var(--green));
        }

        .result-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        .metric-box {
            background: var(--bg-secondary);
            border-radius: var(--r-md);
            padding: 16px;
            border: 1px solid var(--border);
        }

        .metric-label {
            font-size: 11px;
            color: var(--text-ter);
            margin-bottom: 6px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .metric-val {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .metric-sub {
            font-size: 12px;
            color: var(--green-med);
            margin-top: 4px;
        }

        .input-params-display {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            padding: 14px 16px;
            margin-bottom: 24px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 16px;
        }

        .param-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .param-label {
            font-size: 10px;
            color: var(--text-ter);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .param-val {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 14px;
        }

        .ai-alasan-card {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 20px;
            margin-top: 20px;
        }

        .ai-alasan-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        .ai-badge {
            display: inline-flex;
            align-items: center;
            background: var(--green-light);
            color: var(--green-dark);
            font-size: 10px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            letter-spacing: 0.4px;
        }

        .ai-skeleton-line {
            height: 12px;
            border-radius: 6px;
            margin-bottom: 10px;
            background: linear-gradient(90deg, var(--bg-secondary) 25%, rgba(0, 0, 0, 0.06) 37%, var(--bg-secondary) 63%);
            background-size: 400% 100%;
            animation: ai-shimmer 1.4s ease infinite;
        }

        @keyframes ai-shimmer {
            0% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .ai-loading-text {
            display: block;
            font-size: 12px;
            color: var(--text-ter);
            margin-top: 6px;
        }

        .ai-kesimpulan {
            font-size: 13.5px;
            line-height: 1.7;
            color: var(--text-primary);
            margin-bottom: 14px;
        }

        .ai-sublabel {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: var(--text-ter);
            margin-bottom: 8px;
        }

        .ai-list {
            margin: 0 0 14px 0;
            padding-left: 18px;
            font-size: 13px;
            line-height: 1.7;
            color: var(--text-sec);
        }

        .ai-list-warn li {
            color: var(--text-sec);
        }

        .ai-alasan-error {
            font-size: 13px;
            color: var(--red);
            background: rgba(239, 68, 68, 0.06);
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: var(--r-md);
            padding: 12px 14px;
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

            {{-- PARAMETER WAJIB --}}
            <div class="section-label" style="margin-bottom: 14px;">Parameter Wajib (Kualitas Limbah)</div>
            <div class="form-grid3" style="margin-bottom: 28px;">
                <div class="form-group">
                    <label class="form-label">BOD Influent <span style="color:var(--red);">*</span></label>
                    <input class="form-control {{ $errors->has('bod_input') ? 'is-invalid' : '' }}" type="number"
                        step="0.01" min="0" name="bod_input"
                        value="{{ old('bod_input', $input['bod_input'] ?? '') }}" placeholder="250" required>
                    <span class="form-hint">Biochemical Oxygen Demand (mg/L) • Baku mutu efluen max: 30 mg/L</span>
                    @if ($errors->has('bod_input'))
                        <span class="form-error">{{ $errors->first('bod_input') }}</span>
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label">COD Influent <span style="color:var(--red);">*</span></label>
                    <input class="form-control {{ $errors->has('cod_input') ? 'is-invalid' : '' }}" type="number"
                        step="0.01" min="0" name="cod_input"
                        value="{{ old('cod_input', $input['cod_input'] ?? '') }}" placeholder="500" required>
                    <span class="form-hint">Chemical Oxygen Demand (mg/L) • Baku mutu efluen max: 100 mg/L</span>
                    @if ($errors->has('cod_input'))
                        <span class="form-error">{{ $errors->first('cod_input') }}</span>
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label">TSS Influent <span style="color:var(--red);">*</span></label>
                    <input class="form-control {{ $errors->has('tss_input') ? 'is-invalid' : '' }}" type="number"
                        step="0.01" min="0" name="tss_input"
                        value="{{ old('tss_input', $input['tss_input'] ?? '') }}" placeholder="300" required>
                    <span class="form-hint">Total Suspended Solids (mg/L) • Baku mutu efluen max: 100 mg/L</span>
                    @if ($errors->has('tss_input'))
                        <span class="form-error">{{ $errors->first('tss_input') }}</span>
                    @endif
                </div>
            </div>

            {{-- PARAMETER OPERASIONAL --}}
            <div class="section-label" style="margin-bottom: 14px;">Parameter Operasional (Opsional)</div>
            <div class="form-grid2" style="margin-bottom: 24px;">
                <div class="form-group">
                    <label class="form-label">pH</label>
                    <input class="form-control {{ $errors->has('ph') ? 'is-invalid' : '' }}" type="number" step="0.1"
                        min="0" max="14" name="ph" value="{{ old('ph', $input['ph'] ?? '7.0') }}"
                        placeholder="7.0">
                    <span class="form-hint">Derajat keasaman limbah • Rentang normal: 6.0 – 9.0 (default: 7.0)</span>
                    @if ($errors->has('ph'))
                        <span class="form-error">{{ $errors->first('ph') }}</span>
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label">Debit</label>
                    <input class="form-control {{ $errors->has('debit') ? 'is-invalid' : '' }}" type="number"
                        step="0.01" min="0" name="debit" value="{{ old('debit', $input['debit'] ?? '100') }}"
                        placeholder="5000">
                    <span class="form-hint">Volume limbah per hari (m³/hari) • Kapasitas WWTP (default: 100)</span>
                    @if ($errors->has('debit'))
                        <span class="form-error">{{ $errors->first('debit') }}</span>
                    @endif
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
                    Hasil Rekomendasi Teknologi
                </div>

                {{-- INPUT SUMMARY --}}
                <div class="input-params-display">
                    <div class="param-item">
                        <div class="param-label">BOD In</div>
                        <div class="param-val">{{ number_format($input['bod_input'], 1) }} mg/L</div>
                    </div>
                    <div class="param-item">
                        <div class="param-label">COD In</div>
                        <div class="param-val">{{ number_format($input['cod_input'], 1) }} mg/L</div>
                    </div>
                    <div class="param-item">
                        <div class="param-label">TSS In</div>
                        <div class="param-val">{{ number_format($input['tss_input'], 1) }} mg/L</div>
                    </div>
                    <div class="param-item">
                        <div class="param-label">pH</div>
                        <div class="param-val">{{ number_format($input['ph'] ?? 7.0, 2) }}</div>
                    </div>
                    <div class="param-item">
                        <div class="param-label">Debit</div>
                        <div class="param-val">{{ number_format($input['debit'] ?? 100, 0) }} m³/d</div>
                    </div>
                </div>

                {{-- RESULT CARDS --}}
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
                            <div class="result-score">Skor: {{ number_format($item['skor'], 4) }}/5</div>
                            <div class="score-track">
                                <div class="score-fill" style="width:{{ $pct }}%"></div>
                            </div>
                            <div class="result-tags">
                                @if (!empty($item['tingkat']))
                                    <span class="badge badge-green">{{ $item['tingkat'] }}</span>
                                @endif
                                @if (!empty($item['biaya']))
                                    <span class="badge badge-gray">{{ $item['biaya'] }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="border-top:1px solid var(--border);margin:20px 0;"></div>

                {{-- SUMMARY METRICS --}}
                <div class="metrics-grid">
                    <div class="metric-box">
                        <div class="metric-label">Teknologi Rekomendasi</div>
                        <div class="metric-val" style="font-size:15px;line-height:1.4;">{{ $hasil[0]['teknologi'] }}</div>
                        <div class="metric-sub">Peringkat #1 (optimal)</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-label">Skor Prediksi</div>
                        <div class="metric-val">{{ number_format($hasil[0]['skor'], 4) }}</div>
                        <div class="metric-sub">dari maksimal 5.0000</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-label">Waktu Proses</div>
                        <div class="metric-val">{{ $responseTime }} <span style="font-size:13px;font-weight:400;">ms</span>
                        </div>
                        <div class="metric-sub">
                            @if ($responseTime < 3000)
                                ✓ Di bawah target 3 detik
                            @else
                                ⚠ Melebihi target 3 detik
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            {{-- AI ALASAN — auto-load, tanpa klik --}}
            <div class="ai-alasan-card" id="ai-alasan-box">
                <div class="ai-alasan-header">
                    <span class="ai-badge">✦ AI</span>
                    <span class="section-label">Alasan Rekomendasi</span>
                </div>

                <div id="ai-alasan-loading">
                    <div class="ai-skeleton-line" style="width:92%"></div>
                    <div class="ai-skeleton-line" style="width:80%"></div>
                    <div class="ai-skeleton-line" style="width:65%"></div>
                    <span class="ai-loading-text">Menganalisis kenapa {{ $hasil[0]['teknologi'] }} direkomendasikan...</span>
                </div>

                <div id="ai-alasan-content" style="display:none;"></div>
                <div id="ai-alasan-error" class="ai-alasan-error" style="display:none;"></div>
            </div>
        @else
            <div class="card" style="text-align:center;padding:40px;">
                <p style="color:var(--text-sec);font-size:14px;">Tidak ada rekomendasi untuk parameter ini. Coba ubah nilai
                    limbah Anda.</p>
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

        // Set default values jika kosong
        document.addEventListener('DOMContentLoaded', function() {
            let phInput = document.querySelector('input[name="ph"]');
            let debitInput = document.querySelector('input[name="debit"]');

            if (phInput && !phInput.value) phInput.value = '7.0';
            if (debitInput && !debitInput.value) debitInput.value = '100';
        });

        // Auto-load alasan AI begitu hasil rekomendasi tampil — tidak perlu klik
        document.addEventListener('DOMContentLoaded', function() {
            const box = document.getElementById('ai-alasan-box');
            if (!box) return; // tidak ada hasil, skip

            const inputData = @json($input ?? []);
            const hasilData = @json($hasil ?? []);

            function escapeHtml(str) {
                const d = document.createElement('div');
                d.textContent = str;
                return d.innerHTML;
            }

            fetch('{{ route('rekomendasi.alasan-ai') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        input: inputData,
                        hasil: hasilData
                    }),
                })
                .then(res => res.json())
                .then(data => {
                    const loading = document.getElementById('ai-alasan-loading');
                    const content = document.getElementById('ai-alasan-content');
                    const errBox = document.getElementById('ai-alasan-error');
                    loading.style.display = 'none';

                    if (data.error) {
                        errBox.textContent = data.error;
                        errBox.style.display = 'block';
                        return;
                    }

                    if (data.format === 'plain') {
                        content.innerHTML = `<p class="ai-kesimpulan">${escapeHtml(data.narasi)}</p>`;
                        content.style.display = 'block';
                        return;
                    }

                    let html = `<p class="ai-kesimpulan">${escapeHtml(data.kesimpulan)}</p>`;

                    if (data.keunggulan && data.keunggulan.length) {
                        html += '<div class="ai-sublabel">Keunggulan</div><ul class="ai-list">';
                        data.keunggulan.forEach(k => html += `<li>${escapeHtml(k)}</li>`);
                        html += '</ul>';
                    }

                    if (data.pertimbangan && data.pertimbangan.length) {
                        html += '<div class="ai-sublabel">Pertimbangan</div><ul class="ai-list ai-list-warn">';
                        data.pertimbangan.forEach(p => html += `<li>${escapeHtml(p)}</li>`);
                        html += '</ul>';
                    }

                    content.innerHTML = html;
                    content.style.display = 'block';
                })
                .catch(() => {
                    document.getElementById('ai-alasan-loading').style.display = 'none';
                    const errBox = document.getElementById('ai-alasan-error');
                    errBox.textContent = 'Gagal memuat alasan AI. Silakan coba lagi.';
                    errBox.style.display = 'block';
                });
        });
    </script>
@endpush
