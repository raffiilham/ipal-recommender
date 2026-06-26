@extends('admin.layout')
@section('title', 'Tambah Teknologi')

@section('admin-content')

<div class="page-header">
  <div>
    <div class="page-title">Tambah Teknologi Baru</div>
    <div class="page-sub">Teknologi ini akan tersedia sebagai pilihan rekomendasi sistem</div>
  </div>
  <a href="{{ route('admin.teknologi.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
</div>

<form action="{{ route('admin.teknologi.store') }}" method="POST">
  @csrf

  <div class="card">
    <div class="card-header">Identitas Teknologi</div>
    <div class="form-grid2">
      <div class="form-group">
        <label class="form-label">Nama Teknologi <span style="color:var(--red)">*</span></label>
        <input class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
               name="nama" value="{{ old('nama') }}"
               placeholder="mis. Moving Bed Biofilm Reactor (MBBR)" required>
        <span class="form-hint">Gunakan nama lengkap dan resmi</span>
      </div>
      <div class="form-group">
        <label class="form-label">Nama Singkat / Akronim</label>
        <input class="form-control {{ $errors->has('nama_singkat') ? 'is-invalid' : '' }}"
               name="nama_singkat" value="{{ old('nama_singkat') }}"
               placeholder="mis. MBBR" style="text-transform:uppercase;">
        <span class="form-hint">Ditampilkan di tabel dan label</span>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">Karakteristik Teknologi</div>
    <div class="form-grid3">
      <div class="form-group">
        <label class="form-label">Tingkat Pengolahan <span style="color:var(--red)">*</span></label>
        <select class="form-control" name="tingkat" required>
          <option value="">Pilih tingkat...</option>
          <option value="Primer"   {{ old('tingkat') === 'Primer'   ? 'selected' : '' }}>Primer</option>
          <option value="Sekunder" {{ old('tingkat') === 'Sekunder' ? 'selected' : '' }}>Sekunder</option>
          <option value="Tersier"  {{ old('tingkat') === 'Tersier'  ? 'selected' : '' }}>Tersier</option>
        </select>
        <span class="form-hint">Level pengolahan air limbah</span>
      </div>
      <div class="form-group">
        <label class="form-label">Biaya Operasional <span style="color:var(--red)">*</span></label>
        <select class="form-control" name="biaya_operasional" required>
          <option value="">Pilih biaya...</option>
          <option value="Rendah" {{ old('biaya_operasional') === 'Rendah' ? 'selected' : '' }}>Rendah</option>
          <option value="Sedang" {{ old('biaya_operasional') === 'Sedang' ? 'selected' : '' }}>Sedang</option>
          <option value="Tinggi" {{ old('biaya_operasional') === 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
        </select>
        <span class="form-hint">Estimasi biaya O&M tahunan</span>
      </div>
      <div class="form-group">
        <label class="form-label">Kebutuhan Lahan <span style="color:var(--red)">*</span></label>
        <select class="form-control" name="kebutuhan_lahan" required>
          <option value="">Pilih kebutuhan...</option>
          <option value="Kecil"  {{ old('kebutuhan_lahan') === 'Kecil'  ? 'selected' : '' }}>Kecil</option>
          <option value="Sedang" {{ old('kebutuhan_lahan') === 'Sedang' ? 'selected' : '' }}>Sedang</option>
          <option value="Besar"  {{ old('kebutuhan_lahan') === 'Besar'  ? 'selected' : '' }}>Besar</option>
        </select>
        <span class="form-hint">Footprint area yang dibutuhkan</span>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Kelebihan Teknologi</label>
      <textarea class="form-control" name="kelebihan" rows="3"
                placeholder="mis. Efluen berkualitas tinggi, footprint kecil, efisiensi BOD >95%...">{{ old('kelebihan') }}</textarea>
      <span class="form-hint">Keunggulan dibanding teknologi lain</span>
    </div>

    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Kekurangan Teknologi</label>
      <textarea class="form-control" name="kekurangan" rows="3"
                placeholder="mis. Biaya membran dan energi tinggi, perlu perawatan intensif...">{{ old('kekurangan') }}</textarea>
      <span class="form-hint">Keterbatasan atau tantangan penerapan</span>
    </div>
  </div>

  {{-- PREVIEW --}}
  <div class="card" style="background:var(--bg-secondary);border-style:dashed;">
    <div style="font-size:12px;font-weight:600;color:var(--text-sec);margin-bottom:10px;">Preview Card</div>
    <div style="background:var(--bg-primary);border:1px solid var(--border);border-radius:var(--r-lg);padding:16px;">
      <div style="font-size:13px;font-weight:700;" id="prev-nama">—</div>
      <div style="font-size:11px;color:var(--text-ter);margin-top:2px;" id="prev-singkat"></div>
      <div style="display:flex;gap:6px;margin-top:10px;" id="prev-badges"></div>
    </div>
  </div>

  <div class="btn-row">
    <a href="{{ route('admin.teknologi.index') }}" class="btn btn-outline">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan Teknologi</button>
  </div>
</form>

@endsection

@push('scripts')
<script>
  // Live preview
  var fields = {
    nama: document.querySelector('[name=nama]'),
    singkat: document.querySelector('[name=nama_singkat]'),
    tingkat: document.querySelector('[name=tingkat]'),
    biaya: document.querySelector('[name=biaya_operasional]'),
    lahan: document.querySelector('[name=kebutuhan_lahan]'),
  };
  function updatePreview() {
    document.getElementById('prev-nama').textContent = fields.nama.value || '—';
    document.getElementById('prev-singkat').textContent = fields.singkat.value || '';
    var badges = '';
    if (fields.tingkat.value) badges += '<span class="badge badge-green" style="font-size:10px;">' + fields.tingkat.value + '</span>';
    if (fields.biaya.value)   badges += '<span class="badge badge-gray"  style="font-size:10px;">Biaya ' + fields.biaya.value + '</span>';
    if (fields.lahan.value)   badges += '<span class="badge badge-gray"  style="font-size:10px;">Lahan ' + fields.lahan.value + '</span>';
    document.getElementById('prev-badges').innerHTML = badges;
  }
  Object.values(fields).forEach(function(el) { el.addEventListener('input', updatePreview); el.addEventListener('change', updatePreview); });
</script>
@endpush
