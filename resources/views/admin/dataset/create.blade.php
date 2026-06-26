@extends('admin.layout')
@section('title', 'Tambah Data WWTP')

@section('admin-content')

<div class="page-header">
  <div>
    <div class="page-title">Tambah Data WWTP Baru</div>
    <div class="page-sub">Data akan digunakan sebagai basis perhitungan IBCF</div>
  </div>
  <a href="{{ route('admin.dataset.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
</div>

<form action="{{ route('admin.dataset.store') }}" method="POST" id="form-wwtp">
  @csrf

  {{-- INFO --}}
  <div class="card">
    <div class="card-header">Informasi WWTP</div>
    <div class="form-grid2">
      <div class="form-group">
        <label class="form-label">WWTP ID <span style="color:var(--red)">*</span></label>
        <input class="form-control {{ $errors->has('wwtp_id') ? 'is-invalid' : '' }}"
               name="wwtp_id" value="{{ old('wwtp_id') }}"
               placeholder="mis. WWTP_061" required
               style="text-transform:uppercase;">
        <span class="form-hint">Gunakan format: WWTP_XXX</span>
      </div>
      <div class="form-group">
        <label class="form-label">Teknologi <span style="color:var(--red)">*</span></label>
        <select class="form-control {{ $errors->has('teknologi_id') ? 'is-invalid' : '' }}"
                name="teknologi_id" required>
          <option value="">Pilih teknologi pengolahan...</option>
          @foreach($teknologis as $t)
            <option value="{{ $t->id }}" {{ old('teknologi_id') == $t->id ? 'selected' : '' }}>
              {{ $t->nama }} ({{ $t->tingkat }})
            </option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="form-grid2">
      <div class="form-group">
        <label class="form-label">pH</label>
        <input class="form-control" type="number" step="0.1" min="0" max="14"
               name="ph" value="{{ old('ph') }}" placeholder="mis. 7.0">
        <span class="form-hint">Nilai normal: 6–9</span>
      </div>
      <div class="form-group">
        <label class="form-label">Debit (m³/hari)</label>
        <input class="form-control" type="number" step="0.01" min="0"
               name="debit" value="{{ old('debit') }}" placeholder="mis. 500">
        <span class="form-hint">Volume limbah per hari</span>
      </div>
    </div>
  </div>

  {{-- INFLUENT --}}
  <div class="card">
    <div class="card-header">Parameter Influent (Masuk)</div>
    <div class="form-grid3">
      <div class="form-group">
        <label class="form-label">BOD Input (mg/L) <span style="color:var(--red)">*</span></label>
        <input class="form-control {{ $errors->has('bod_input') ? 'is-invalid' : '' }}"
               id="bod-in" type="number" step="0.01" min="0"
               name="bod_input" value="{{ old('bod_input') }}"
               placeholder="mis. 250" required oninput="hitungRating()">
      </div>
      <div class="form-group">
        <label class="form-label">COD Input (mg/L) <span style="color:var(--red)">*</span></label>
        <input class="form-control {{ $errors->has('cod_input') ? 'is-invalid' : '' }}"
               type="number" step="0.01" min="0"
               name="cod_input" value="{{ old('cod_input') }}"
               placeholder="mis. 500" required>
      </div>
      <div class="form-group">
        <label class="form-label">TSS Input (mg/L) <span style="color:var(--red)">*</span></label>
        <input class="form-control {{ $errors->has('tss_input') ? 'is-invalid' : '' }}"
               type="number" step="0.01" min="0"
               name="tss_input" value="{{ old('tss_input') }}"
               placeholder="mis. 300" required>
      </div>
    </div>
  </div>

  {{-- EFFLUENT --}}
  <div class="card">
    <div class="card-header">Parameter Effluent (Keluar)</div>
    <div class="form-grid3">
      <div class="form-group">
        <label class="form-label">BOD Output (mg/L) <span style="color:var(--red)">*</span></label>
        <input class="form-control {{ $errors->has('bod_output') ? 'is-invalid' : '' }}"
               id="bod-out" type="number" step="0.01" min="0"
               name="bod_output" value="{{ old('bod_output') }}"
               placeholder="mis. 20" required oninput="hitungRating()">
        <span class="form-hint">Baku mutu: ≤ 30 mg/L</span>
      </div>
      <div class="form-group">
        <label class="form-label">COD Output (mg/L) <span style="color:var(--red)">*</span></label>
        <input class="form-control {{ $errors->has('cod_output') ? 'is-invalid' : '' }}"
               type="number" step="0.01" min="0"
               name="cod_output" value="{{ old('cod_output') }}"
               placeholder="mis. 80" required>
        <span class="form-hint">Baku mutu: ≤ 100 mg/L</span>
      </div>
      <div class="form-group">
        <label class="form-label">TSS Output (mg/L) <span style="color:var(--red)">*</span></label>
        <input class="form-control {{ $errors->has('tss_output') ? 'is-invalid' : '' }}"
               type="number" step="0.01" min="0"
               name="tss_output" value="{{ old('tss_output') }}"
               placeholder="mis. 25" required>
        <span class="form-hint">Baku mutu: ≤ 100 mg/L</span>
      </div>
    </div>

    {{-- Rating Preview --}}
    <div style="background:var(--bg-secondary);border-radius:var(--r-md);padding:12px 16px;display:flex;align-items:center;justify-content:space-between;">
      <div>
        <div style="font-size:12px;font-weight:500;margin-bottom:2px;">Rating Otomatis (dari reduksi BOD)</div>
        <div style="font-size:12px;color:var(--text-sec);">Berdasarkan Permen LHK P.68/2016: ≥95%→★5 | ≥85%→★4 | ≥70%→★3 | ≥50%→★2 | <50%→★1</div>
      </div>
      <div id="rating-preview" style="font-size:20px;font-weight:700;color:var(--green);min-width:60px;text-align:right;">—</div>
    </div>
  </div>

  <div class="btn-row">
    <a href="{{ route('admin.dataset.index') }}" class="btn btn-outline">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan & Hitung Rating</button>
  </div>
</form>

@endsection

@push('scripts')
<script>
function hitungRating() {
  var bodIn  = parseFloat(document.getElementById('bod-in').value)  || 0;
  var bodOut = parseFloat(document.getElementById('bod-out').value) || 0;
  var el = document.getElementById('rating-preview');
  if (bodIn <= 0) { el.textContent = '—'; return; }
  var eff = ((bodIn - bodOut) / bodIn) * 100;
  var rating = eff >= 95 ? 5 : eff >= 85 ? 4 : eff >= 70 ? 3 : eff >= 50 ? 2 : 1;
  el.textContent = '★ ' + rating;
  el.style.color = rating >= 4 ? '#3B6D11' : rating === 3 ? '#ca8a04' : '#dc2626';
}
</script>
@endpush
