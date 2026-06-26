@extends('admin.layout')
@section('title', 'Edit Teknologi')

@section('admin-content')

<div class="page-header">
  <div>
    <div class="page-title">Edit Teknologi</div>
    <div class="page-sub">{{ $teknologi->nama }}</div>
  </div>
  <a href="{{ route('admin.teknologi.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
</div>

{{-- Info data terkait --}}
@if($teknologi->jumlahData() > 0)
<div style="background:var(--yellow-light);border:1px solid #fde68a;border-radius:var(--r-md);padding:10px 16px;margin-bottom:16px;font-size:13px;color:var(--yellow);">
  ⚠ Teknologi ini digunakan di <strong>{{ $teknologi->jumlahData() }}</strong> entri dataset WWTP.
  Perubahan nama tidak akan memengaruhi data yang sudah ada.
</div>
@endif

<form action="{{ route('admin.teknologi.update', $teknologi->id) }}" method="POST">
  @csrf @method('PUT')

  <div class="card">
    <div class="card-header">Identitas Teknologi</div>
    <div class="form-grid2">
      <div class="form-group">
        <label class="form-label">Nama Teknologi <span style="color:var(--red)">*</span></label>
        <input class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
               name="nama" value="{{ old('nama', $teknologi->nama) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Nama Singkat / Akronim</label>
        <input class="form-control"
               name="nama_singkat" value="{{ old('nama_singkat', $teknologi->nama_singkat) }}"
               style="text-transform:uppercase;">
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">Karakteristik Teknologi</div>
    <div class="form-grid3">
      <div class="form-group">
        <label class="form-label">Tingkat Pengolahan <span style="color:var(--red)">*</span></label>
        <select class="form-control" name="tingkat" required>
          @foreach(['Primer','Sekunder','Tersier'] as $opt)
            <option value="{{ $opt }}" {{ old('tingkat', $teknologi->tingkat) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Biaya Operasional <span style="color:var(--red)">*</span></label>
        <select class="form-control" name="biaya_operasional" required>
          @foreach(['Rendah','Sedang','Tinggi'] as $opt)
            <option value="{{ $opt }}" {{ old('biaya_operasional', $teknologi->biaya_operasional) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Kebutuhan Lahan <span style="color:var(--red)">*</span></label>
        <select class="form-control" name="kebutuhan_lahan" required>
          @foreach(['Kecil','Sedang','Besar'] as $opt)
            <option value="{{ $opt }}" {{ old('kebutuhan_lahan', $teknologi->kebutuhan_lahan) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Kelebihan Teknologi</label>
      <textarea class="form-control" name="kelebihan" rows="3">{{ old('kelebihan', $teknologi->kelebihan) }}</textarea>
    </div>

    <div class="form-group" style="margin-bottom:0;">
      <label class="form-label">Kekurangan Teknologi</label>
      <textarea class="form-control" name="kekurangan" rows="3">{{ old('kekurangan', $teknologi->kekurangan) }}</textarea>
    </div>
  </div>

  {{-- Stats --}}
  <div class="card" style="background:var(--bg-secondary);">
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;text-align:center;">
      <div>
        <div style="font-size:11px;color:var(--text-sec);margin-bottom:4px;">Jumlah Data WWTP</div>
        <div style="font-size:22px;font-weight:700;">{{ $teknologi->jumlahData() }}</div>
      </div>
      <div>
        <div style="font-size:11px;color:var(--text-sec);margin-bottom:4px;">Rata-rata Rating</div>
        <div style="font-size:22px;font-weight:700;color:var(--green);">★ {{ $teknologi->avgRating() }}</div>
      </div>
      <div>
        <div style="font-size:11px;color:var(--text-sec);margin-bottom:4px;">Status</div>
        <div style="font-size:14px;font-weight:600;color:{{ $teknologi->aktif ? 'var(--green)' : 'var(--red)' }};">
          {{ $teknologi->aktif ? '✓ Aktif' : '✕ Nonaktif' }}
        </div>
      </div>
    </div>
  </div>

  <div class="btn-row">
    <a href="{{ route('admin.teknologi.index') }}" class="btn btn-outline">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
  </div>
</form>

@endsection
