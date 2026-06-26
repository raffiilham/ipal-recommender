@extends('admin.layout')
@section('title', 'Kelola Teknologi')

@push('styles')
    <style>
        .tek-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .tek-card {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: box-shadow .2s;
        }

        .tek-card:hover {
            box-shadow: 0 3px 12px rgba(0, 0, 0, .07);
        }

        .tek-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .tek-name {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.4;
        }

        .tek-short {
            font-size: 11px;
            color: var(--text-ter);
            margin-top: 2px;
        }

        .tek-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .tek-stat {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-sec);
            padding: 6px 0;
            border-top: 1px solid var(--border);
        }

        .tek-stat strong {
            color: var(--text-primary);
        }

        .tek-desc {
            font-size: 12px;
            color: var(--text-sec);
            line-height: 1.5;
        }

        .tek-actions {
            display: flex;
            gap: 6px;
            padding-top: 4px;
        }

        .level-badge {
            font-size: 10px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
            letter-spacing: .2px;
        }

        .level-primer {
            background: #fef3c7;
            color: #92400e;
        }

        .level-sekunder {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .level-tersier {
            background: #ede9fe;
            color: #5b21b6;
        }

        .biaya-tinggi {
            background: var(--red-light);
            color: var(--red);
        }

        .biaya-sedang {
            background: #fef3c7;
            color: #92400e;
        }

        .biaya-rendah {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .star-avg {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            font-size: 13px;
            font-weight: 700;
            color: var(--green);
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .tek-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            .page-header .btn {
                width: 100%;
                text-align: center;
            }

            .tek-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .tek-card {
                padding: 16px;
            }

            .tek-name {
                font-size: 15px;
            }

            .tek-short {
                font-size: 12px;
            }

            .tek-desc {
                font-size: 13px;
                line-height: 1.6;
            }

            .tek-stat {
                font-size: 13px;
            }

            .tek-actions {
                flex-direction: column;
            }

            .tek-actions .btn,
            .tek-actions form,
            .tek-actions button {
                width: 100%;
            }
        }
    </style>
@endpush

@section('admin-content')

    <div class="page-header">
        <div>
            <div class="page-title">Kelola Teknologi</div>
            <div class="page-sub">{{ $teknologis->count() }} jenis teknologi pengolahan limbah terdaftar</div>
        </div>
        <a href="{{ route('admin.teknologi.create') }}" class="btn btn-primary btn-sm">+ Tambah Teknologi</a>
    </div>

    @if ($teknologis->count())
        <div class="tek-grid">
            @foreach ($teknologis as $t)
                @php
                    $avg = $t->avgRating();
                    $levelClass = 'level-' . strtolower($t->tingkat);
                    $biayaClass = 'biaya-' . strtolower($t->biaya_operasional);
                @endphp
                <div class="tek-card">
                    {{-- HEAD --}}
                    <div class="tek-head">
                        <div>
                            <div class="tek-name">{{ $t->nama }}</div>
                            @if ($t->nama_singkat)
                                <div class="tek-short">{{ $t->nama_singkat }}</div>
                            @endif
                        </div>
                        @if ($avg > 0)
                            <div class="star-avg">★ {{ $avg }}</div>
                        @endif
                    </div>

                    {{-- META BADGES --}}
                    <div class="tek-meta">
                        <span class="badge level-badge {{ $levelClass }}">{{ $t->tingkat }}</span>
                        <span class="badge level-badge {{ $biayaClass }}">Biaya {{ $t->biaya_operasional }}</span>
                        <span class="badge badge-gray" style="font-size:10px;">Lahan {{ $t->kebutuhan_lahan }}</span>
                    </div>

                    {{-- KELEBIHAN --}}
                    @if ($t->kelebihan)
                        <div class="tek-desc">
                            <strong style="font-size:11px;color:var(--text-sec);">✓ Kelebihan:</strong><br>
                            {{ Str::limit($t->kelebihan, 80) }}
                        </div>
                    @endif

                    {{-- KEKURANGAN --}}
                    @if ($t->kekurangan)
                        <div class="tek-desc">
                            <strong style="font-size:11px;color:var(--text-sec);">✕ Kekurangan:</strong><br>
                            {{ Str::limit($t->kekurangan, 80) }}
                        </div>
                    @endif

                    {{-- STATS --}}
                    <div class="tek-stat">
                        <span>Jumlah data WWTP</span>
                        <strong>{{ $t->wwtps_count }}</strong>
                    </div>

                    {{-- ACTIONS --}}
                    <div class="tek-actions">
                        <a href="{{ route('admin.teknologi.edit', $t->id) }}" class="btn btn-outline btn-sm"
                            style="flex:1;text-align:center;">Edit</a>

                        @if ($t->wwtps_count == 0)
                            <form action="{{ route('admin.teknologi.destroy', $t->id) }}" method="POST" class="form-del">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-del-trigger">Hapus</button>
                            </form>
                        @else
                            <button class="btn btn-sm" disabled
                                style="color:var(--text-ter);border:1px solid var(--border);cursor:not-allowed;"
                                title="Tidak dapat dihapus karena masih digunakan di {{ $t->wwtps_count }} data WWTP">
                                Hapus
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card" style="text-align:center;padding:60px 40px;">
            <div style="font-size:40px;margin-bottom:14px;">⚙️</div>
            <div style="font-size:15px;font-weight:600;margin-bottom:6px;">Belum ada teknologi</div>
            <p style="font-size:13px;color:var(--text-sec);margin-bottom:20px;">
                Tambahkan jenis teknologi pengolahan limbah yang akan digunakan dalam sistem rekomendasi.
            </p>
            <a href="{{ route('admin.teknologi.create') }}" class="btn btn-primary">+ Tambah Teknologi</a>
        </div>
    @endif

@endsection
