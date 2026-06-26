@extends('admin.layout')
@section('title', 'Edit Data WWTP')

@section('admin-content')

<div class="page-header">
  <div>
    <div class="page-title">Edit Data — {{ $wwtp->wwtp_id }}</div>
    <div class="page-sub">Perbarui data parameter dan effluent WWTP</div>
  </div>
  <a href="{{ route('admin.dataset.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
</div>

<form action="{{ route('admin.dataset.update', $wwtp->id) }}" method="POST">
  @csrf @method('PUT')

  <div class="card">
    <div class="card-header">Informasi WWTP</div>
    <div class="form-grid2">
      <div class="form-group">
        <label class="form-label">WWTP ID</label>
        <input class="form-control" value="{{ $wwtp->wwtp_id }}" disabled style="background:var(--bg-secondary);">
        <span class="form-hint">WWTP ID tidak dapat diubah</span>
      </div>
      <div class="form-group">
        <label class="form-label">Teknologi <span style="color:var(--red)">*</span></label>
        <select class="form-control" name="teknologi_id" required>
          @foreach($teknologis as $t)
            <option value="{{ $t->id }}" {{ $wwtp->teknologi_id == $t->id ? 'selected' : '' }}>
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
               name="ph" value="{{ old('ph', $wwtp->ph) }}" placeholder="7.0">
      </div>
      <div class="form-group">
        <label class="form-label">Debit (m³/hari)</label>
        <input class="form-control" type="number" step="0.01" min="0"
               name="debit" value="{{ old('debit', $wwtp->debit) }}">
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">Parameter Influent</div>
    <div class="form-grid3">
      <div class="form-group">
        <label class="form-label">BOD Input (mg/L)</label>
        <input class="form-control" id="bod-in" type="number" step="0.01" name="bod_input"
               value="{{ old('bod_input', $wwtp->bod_input) }}" required oninput="hitungRating()">
      </div>
      <div class="form-group">
        <label class="form-label">COD Input (mg/L)</label>
        <input class="form-control" type="number" step="0.01" name="cod_input"
               value="{{ old('cod_input', $wwtp->cod_input) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">TSS Input (mg/L)</label>
        <input class="form-control" type="number" step="0.01" name="tss_input"
               value="{{ old('tss_input', $wwtp->tss_input) }}" required>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">Parameter Effluent</div>
    <div class="form-grid3">
      <div class="form-group">
        <label class="form-label">BOD Output (mg/L)</label>
        <input class="form-control" id="bod-out" type="number" step="0.01" name="bod_output"
               value="{{ old('bod_output', $wwtp->bod_output) }}" required oninput="hitungRating()">
      </div>
      <div class="form-group">
        <label class="form-label">COD Output (mg/L)</label>
        <input class="form-control" type="number" step="0.01" name="cod_output"
               value="{{ old('cod_output', $wwtp->cod_output) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">TSS Output (mg/L)</label>
        <input class="form-control" type="number" step="0.01" name="tss_output"
               value="{{ old('tss_output', $wwtp->tss_output) }}" required>
      </div>
    </div>
    <div style="background:var(--bg-secondary);border-radius:var(--r-md);padding:12px 16px;display:flex;align-items:center;justify-content:space-between;">
      <div>
        <div style="font-size:12px;font-weight:500;">Rating Saat Ini: <span class="rating r{{ $wwtp->rating }}" style="font-size:12px;">★ {{ $wwtp->rating }}</span></div>
        <div style="font-size:12px;color:var(--text-sec);margin-top:2px;">Rating akan dihitung ulang otomatis saat disimpan</div>
      </div>
      <div id="rating-preview" style="font-size:20px;font-weight:700;color:var(--green);min-width:60px;text-align:right;">★ {{ $wwtp->rating }}</div>
    </div>
  </div>

  <div class="btn-row">
    <a href="{{ route('admin.dataset.index') }}" class="btn btn-outline">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
