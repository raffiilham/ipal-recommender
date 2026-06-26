@extends('admin.layout')
@section('title', 'Similarity Matrix')

@push('styles')
<style>
  .matrix-wrap { overflow-x: auto; border: 1px solid var(--border); border-radius: var(--r-lg); }
  .matrix-table { border-collapse: collapse; font-size: 12px; min-width: 100%; }
  .matrix-table th,
  .matrix-table td { padding: 9px 14px; border: 1px solid var(--border); white-space: nowrap; }
  .matrix-table thead th { background: var(--bg-secondary); font-weight: 600; font-size: 11px; color: var(--text-sec); }
  .matrix-table .row-header { background: var(--bg-secondary); font-weight: 600; }
  .cell-self { background: var(--bg-tertiary); color: var(--text-ter); font-weight: 600; }
  .cell-high { color: var(--green-dark); font-weight: 600; }
  .cell-med  { color: var(--text-primary); }
  .cell-low  { color: var(--text-ter); }
  .cell-neg  { color: var(--red); }

  .info-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
  .info-box  { background: var(--bg-secondary); border-radius: var(--r-md); padding: 14px 16px; }
  .info-label{ font-size: 11px; color: var(--text-sec); margin-bottom: 4px; }
  .info-val  { font-size: 20px; font-weight: 700; }
  .info-sub  { font-size: 11px; color: var(--green-med); margin-top: 3px; }

  .legend { display: flex; align-items: center; gap: 16px; font-size: 12px; margin-top: 12px; flex-wrap: wrap; }
  .legend-item { display: flex; align-items: center; gap: 5px; }
  .legend-dot  { width: 10px; height: 10px; border-radius: 2px; }
</style>
@endpush

@section('admin-content')

<div class="page-header">
  <div>
    <div class="page-title">Similarity Matrix</div>
    <div class="page-sub">
      Adjusted cosine similarity antar teknologi (IBCF, k=2)
      @if($lastCalc)
        · Dihitung {{ \Carbon\Carbon::parse($lastCalc)->diffForHumans() }}
      @endif
    </div>
  </div>
  <form action="{{ route('admin.similarity.recalculate') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-primary btn-sm">🔄 Hitung Ulang dari Dataset</button>
  </form>
</div>

@if($matrices->count())

  {{-- INFO STATS --}}
  @php
    $allVals = $matrices->flatten()->pluck('similarity_value')->filter(fn($v) => $v < 1.0);
    $maxSim  = round($allVals->max(), 4);
    $minSim  = round($allVals->min(), 4);
    $avgSim  = round($allVals->avg(), 4);
    $highPairs = $allVals->filter(fn($v) => $v > 0.3)->count();
  @endphp
  <div class="info-grid">
    <div class="info-box">
      <div class="info-label">Jumlah Teknologi</div>
      <div class="info-val">{{ $teknologis->count() }}</div>
      <div class="info-sub">dalam matrix</div>
    </div>
    <div class="info-box">
      <div class="info-label">Similarity Tertinggi</div>
      <div class="info-val">{{ $maxSim }}</div>
      <div class="info-sub">pasangan paling mirip</div>
    </div>
    <div class="info-box">
      <div class="info-label">Similarity Rata-rata</div>
      <div class="info-val">{{ $avgSim }}</div>
      <div class="info-sub">tidak termasuk diagonal</div>
    </div>
    <div class="info-box">
      <div class="info-label">Pasangan Mirip (>0.3)</div>
      <div class="info-val">{{ $highPairs }}</div>
      <div class="info-sub">dari {{ $teknologis->count() * ($teknologis->count()-1) }} total</div>
    </div>
  </div>

  {{-- MATRIX TABLE --}}
  <div class="card" style="padding:0;overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--border);">
      <div style="font-size:13px;font-weight:600;">Tabel Similarity Antar Teknologi</div>
      <div style="font-size:12px;color:var(--text-sec);">Nilai range: -1.0 hingga +1.0</div>
    </div>
    <div class="matrix-wrap">
      <table class="matrix-table">
        <thead>
          <tr>
            <th style="background:var(--bg-secondary);">Teknologi \ Item</th>
            @foreach($teknologis as $tekB)
              <th title="{{ $tekB }}">{{ Str::limit($tekB, 18) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($teknologis as $tekA)
            <tr>
              <td class="row-header" title="{{ $tekA }}">{{ Str::limit($tekA, 22) }}</td>
              @foreach($teknologis as $tekB)
                @php
                  $entry = ($matrices[$tekA] ?? collect())->where('teknologi_b', $tekB)->first();
                  $val   = $entry ? $entry->similarity_value : null;

                  if ($tekA === $tekB) {
                    $cellClass = 'cell-self';
                    $display   = '1.00';
                  } elseif ($val === null) {
                    $cellClass = 'cell-low';
                    $display   = '—';
                  } elseif ($val >= 0.3) {
                    $cellClass = 'cell-high';
                    $display   = number_format($val, 4);
                  } elseif ($val >= 0) {
                    $cellClass = 'cell-med';
                    $display   = number_format($val, 4);
                  } elseif ($val >= -0.2) {
                    $cellClass = 'cell-low';
                    $display   = number_format($val, 4);
                  } else {
                    $cellClass = 'cell-neg';
                    $display   = number_format($val, 4);
                  }
                @endphp
                <td class="{{ $cellClass }}" style="text-align:center;">{{ $display }}</td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- LEGEND --}}
    <div style="padding:12px 18px;border-top:1px solid var(--border);background:var(--bg-secondary);">
      <div class="legend">
        <div class="legend-item">
          <div class="legend-dot" style="background:var(--green-dark);"></div>
          <span style="color:var(--green-dark);font-weight:600;">≥ 0.30 — Sangat Mirip</span>
        </div>
        <div class="legend-item">
          <div class="legend-dot" style="background:var(--text-primary);"></div>
          <span>0.00 – 0.29 — Cukup Mirip</span>
        </div>
        <div class="legend-item">
          <div class="legend-dot" style="background:var(--text-ter);"></div>
          <span style="color:var(--text-ter);">-0.20 – -0.01 — Sedikit Berbeda</span>
        </div>
        <div class="legend-item">
          <div class="legend-dot" style="background:var(--red);"></div>
          <span style="color:var(--red);">&lt; -0.20 — Sangat Berbeda</span>
        </div>
        <div class="legend-item">
          <div class="legend-dot" style="background:var(--bg-tertiary);border:1px solid var(--border);"></div>
          <span style="color:var(--text-ter);">1.00 — Diagonal (sama)</span>
        </div>
      </div>
    </div>
  </div>

  {{-- RUMUS --}}
  <div class="card" style="background:var(--bg-secondary);">
    <div style="font-size:13px;font-weight:600;margin-bottom:12px;">Cara Kerja Algoritma IBCF-kNN</div>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
      <div>
        <div style="font-size:11px;font-weight:600;color:var(--text-sec);margin-bottom:6px;">1. Adjusted Cosine Similarity</div>
        <div style="font-family:monospace;font-size:11px;background:var(--bg-primary);border:1px solid var(--border);border-radius:var(--r-md);padding:10px;line-height:1.7;color:var(--text-primary);">
          sim(i,j) = <br>
          &nbsp;&nbsp;Σ(r_ui - r̄_u)(r_uj - r̄_u)<br>
          &nbsp;&nbsp;──────────────────────<br>
          &nbsp;&nbsp;√Σ(r_ui-r̄_u)² · √Σ(r_uj-r̄_u)²
        </div>
      </div>
      <div>
        <div style="font-size:11px;font-weight:600;color:var(--text-sec);margin-bottom:6px;">2. k-NN Selection (k=2)</div>
        <div style="font-size:12px;color:var(--text-sec);line-height:1.7;background:var(--bg-primary);border:1px solid var(--border);border-radius:var(--r-md);padding:10px;">
          Dari matrix ini, dipilih <strong>2 teknologi tetangga terdekat</strong> (nilai sim tertinggi) untuk menghitung prediksi rating teknologi target.
        </div>
      </div>
      <div>
        <div style="font-size:11px;font-weight:600;color:var(--text-sec);margin-bottom:6px;">3. Prediksi Skor</div>
        <div style="font-family:monospace;font-size:11px;background:var(--bg-primary);border:1px solid var(--border);border-radius:var(--r-md);padding:10px;line-height:1.7;color:var(--text-primary);">
          r̂_ui = <br>
          &nbsp;&nbsp;Σ sim(i,j) × r_uj<br>
          &nbsp;&nbsp;─────────────────<br>
          &nbsp;&nbsp;Σ |sim(i,j)|
        </div>
      </div>
    </div>
  </div>

@else

  <div class="card" style="text-align:center;padding:70px 40px;">
    <div style="font-size:46px;margin-bottom:16px;">🔢</div>
    <div style="font-size:16px;font-weight:600;margin-bottom:8px;">Matrix belum dihitung</div>
    <p style="font-size:13px;color:var(--text-sec);max-width:420px;margin:0 auto 24px;">
      Klik tombol di bawah untuk menghitung kemiripan antar teknologi berdasarkan data historis WWTP menggunakan adjusted cosine similarity.
    </p>
    <form action="{{ route('admin.similarity.recalculate') }}" method="POST">
      @csrf
      <button type="submit" class="btn btn-primary">🔄 Hitung Similarity Matrix Sekarang</button>
    </form>
    <div style="margin-top:16px;font-size:12px;color:var(--text-ter);">
      Pastikan Flask API berjalan dan dataset sudah di-import sebelum menghitung.
    </div>
  </div>

@endif

@endsection
