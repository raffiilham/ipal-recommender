@extends('layouts.app')
@section('title', 'Import Data LTP')

@push('styles')
    <style>
        .card {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 20px 24px;
            margin-bottom: 16px;
        }

        .card-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-pri);
            margin: 0 0 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-title svg {
            color: var(--green);
            flex-shrink: 0;
        }

        .card-divider {
            height: 1px;
            background: var(--border);
            margin: 20px -24px;
        }

        /* Drop Zone */
        .drop-zone {
            border: 2px dashed var(--border);
            border-radius: var(--r-lg);
            padding: 36px 24px;
            text-align: center;
            cursor: pointer;
            transition: border-color .15s, background .15s;
            background: var(--bg-secondary);
            position: relative;
        }

        .drop-zone:hover,
        .drop-zone.dragover {
            border-color: var(--green);
            background: var(--green-light);
        }

        .drop-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .drop-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--bg-primary);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            transition: border-color .15s;
        }

        .drop-zone:hover .drop-icon,
        .drop-zone.dragover .drop-icon {
            border-color: var(--green);
        }

        .drop-icon svg {
            color: var(--green);
        }

        .drop-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .drop-subtitle {
            font-size: 12px;
            color: var(--text-sec);
            margin-bottom: 12px;
        }

        .drop-formats {
            display: flex;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .format-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
            border: 1px solid var(--border);
            background: var(--bg-primary);
            color: var(--text-sec);
        }

        .format-badge.csv {
            border-color: #86efac;
            color: #166534;
            background: #f0fdf4;
        }

        .format-badge.xlsx {
            border-color: #93c5fd;
            color: #1e3a8a;
            background: #eff6ff;
        }

        .format-badge.xls {
            border-color: #fca5a5;
            color: #7f1d1d;
            background: #fef2f2;
        }

        /* File preview */
        .file-preview {
            display: none;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border: 1px solid var(--green);
            border-radius: var(--r-md);
            background: var(--green-light);
            margin-top: 12px;
        }

        .file-preview.visible {
            display: flex;
        }

        .file-preview-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: white;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .file-preview-info {
            flex: 1;
            min-width: 0;
        }

        .file-preview-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-preview-size {
            font-size: 11px;
            color: var(--text-sec);
            margin-top: 2px;
        }

        .file-preview-remove {
            width: 26px;
            height: 26px;
            border-radius: var(--r-md);
            border: 1px solid var(--border);
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-ter);
            transition: color .12s, border-color .12s;
            flex-shrink: 0;
        }

        .file-preview-remove:hover {
            color: #dc2626;
            border-color: #fca5a5;
        }

        /* Date inputs */
        .date-input-wrap {
            display: flex;
            align-items: center;
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            background: var(--bg-primary);
            transition: border-color .12s;
            overflow: hidden;
        }

        .date-input-wrap:focus-within {
            border-color: var(--green);
        }

        .date-input-wrap:has(.tanggal-input.invalid) {
            border-color: #fca5a5;
        }

        .btn-calendar {
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-secondary);
            border: none;
            border-right: 1px solid var(--border);
            cursor: pointer;
            color: var(--text-ter);
            padding: 0;
            transition: color .12s, background .12s;
        }

        .btn-calendar:hover {
            color: var(--green);
            background: var(--green-light);
        }

        .tanggal-input {
            height: 36px;
            padding: 0 12px;
            border: none;
            font-size: 13px;
            color: var(--text-primary);
            background: transparent;
            outline: none;
            flex: 1;
            min-width: 0;
            font-family: var(--font-mono, monospace);
            letter-spacing: 1px;
        }

        .tanggal-input.invalid {
            color: #dc2626;
        }

        .date-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 560px) {
            .date-row {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .modal-box {
                max-width: calc(100vw - 24px);
            }

            .modal-header,
            .modal-body,
            .modal-footer {
                padding-left: 16px;
                padding-right: 16px;
            }
        }

        /* Info box */
        .info-box {
            display: flex;
            gap: 10px;
            padding: 10px 14px;
            border-radius: var(--r-md);
            font-size: 12px;
            line-height: 1.6;
        }

        .info-box svg {
            flex-shrink: 0;
            margin-top: 1px;
        }

        .info-box.success {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #166534;
        }

        .info-box.error {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 16px;
            border-radius: var(--r-md);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid var(--border);
            background: var(--bg-primary);
            color: var(--text-sec);
            text-decoration: none;
            transition: background .12s;
        }

        .btn:hover {
            background: var(--bg-secondary);
        }

        .btn-primary {
            background: var(--green);
            color: white;
            border-color: var(--green);
        }

        .btn-primary:hover {
            background: var(--green-dark);
            border-color: var(--green-dark);
        }

        .btn-primary:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        /* Progress */
        .progress-wrap {
            display: none;
            margin-top: 12px;
        }

        .progress-wrap.visible {
            display: block;
        }

        .progress-label {
            font-size: 12px;
            color: var(--text-sec);
            margin-bottom: 6px;
            display: flex;
            justify-content: space-between;
        }

        .progress-bar-bg {
            height: 5px;
            background: var(--border);
            border-radius: 99px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: var(--green);
            border-radius: 99px;
            transition: width .3s ease;
            width: 0%;
        }

        /* Filter */
        .form-select {
            height: 32px;
            padding: 0 28px 0 10px;
            font-size: 12px;
            color: var(--text-primary);
            background-color: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            outline: none;
            appearance: none;
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2364748b'%3E%3Cpath d='M7 10l5 5 5-5H7z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 6px center;
            background-size: 16px;
            min-width: 120px;
            transition: border-color .12s;
        }

        .form-select:focus {
            border-color: var(--green);
        }

        .btn-reset {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 32px;
            padding: 0 10px;
            font-size: 12px;
            border-radius: var(--r-md);
            border: 1px solid var(--border);
            background: var(--bg-primary);
            color: var(--text-sec);
            text-decoration: none;
            cursor: pointer;
            transition: all .12s;
        }

        .btn-reset:hover {
            border-color: var(--text-ter);
            color: var(--text-primary);
        }

        /* ══ Document table ══ */
        .doc-section {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
            box-shadow: 0 1px 8px rgba(0, 0, 0, .06), 0 0 0 1px rgba(0, 0, 0, .02);
            margin-bottom: 16px;
        }

        .doc-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 24px;
            background: var(--bg-primary);
            border-bottom: 2px solid var(--border);
        }

        .doc-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .doc-header-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--green-light);
            border: 1px solid #c0dd97;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .doc-header-icon svg {
            color: var(--green-dark, #27500A);
        }

        .doc-header-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .doc-header-sub {
            font-size: 11px;
            color: var(--text-ter);
            margin-top: 2px;
        }

        .doc-count-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 20px;
            padding: 0 7px;
            border-radius: 99px;
            background: var(--green);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
            margin-left: 8px;
            vertical-align: middle;
        }

        /* Table */
        .doc-table {
            width: 100%;
            border-collapse: collapse;
        }

        .doc-table thead tr {
            background: var(--bg-secondary);
        }

        .doc-table th {
            text-align: left;
            font-size: 10px;
            font-weight: 700;
            color: var(--text-ter);
            text-transform: uppercase;
            letter-spacing: .6px;
            padding: 10px 16px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .doc-table th:first-child {
            padding-left: 24px;
        }

        .doc-table th:last-child {
            padding-right: 24px;
            text-align: center;
        }

        .doc-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .doc-table td:first-child {
            padding-left: 24px;
        }

        .doc-table td:last-child {
            padding-right: 24px;
        }

        .doc-table tbody tr:last-child td {
            border-bottom: none;
        }

        .doc-table tbody tr {
            transition: background .1s;
        }

        .doc-table tbody tr:hover td {
            background: var(--bg-secondary);
        }

        /* File cell */
        .file-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .file-cell-ico {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--green-light);
            border: 1px solid #c6e29a;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .file-cell-ico svg {
            color: var(--green-dark, #27500A);
        }

        .file-cell-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-cell-ext {
            font-size: 10px;
            font-weight: 700;
            color: var(--text-ter);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-top: 2px;
        }

        /* Date range pill */
        .date-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: var(--font-mono, monospace);
            font-size: 11px;
            color: var(--text-sec);
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            padding: 4px 10px;
            white-space: nowrap;
        }

        /* Upload time */
        .time-main {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .time-sub {
            font-size: 11px;
            color: var(--text-ter);
            margin-top: 2px;
        }

        /* Badge */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 20px;
        }

        .badge::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            display: inline-block;
        }

        .badge-ok {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .badge-ok::before {
            background: var(--green);
        }

        .badge-err {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-err::before {
            background: #dc2626;
        }

        /* Action buttons */
        .btn-dl {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 30px;
            padding: 0 12px;
            border-radius: var(--r-md);
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid var(--green);
            background: var(--green);
            color: #fff;
            transition: all .12s;
        }

        .btn-dl:hover {
            background: var(--green-dark);
            border-color: var(--green-dark);
        }

        .btn-del {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 30px;
            padding: 0 10px;
            border-radius: var(--r-md);
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid var(--border);
            background: var(--bg-primary);
            color: var(--text-sec);
            transition: all .12s;
        }

        .btn-del:hover {
            border-color: #fca5a5;
            background: #fef2f2;
            color: #991b1b;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 56px 36px;
            color: var(--text-ter);
        }

        .empty-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            border: 2px dashed var(--border);
            background: var(--bg-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
        }

        .empty-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-sec);
            margin-bottom: 4px;
        }

        /* Datepicker */
        .datepicker-popup {
            position: fixed;
            z-index: 9999;
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 14px;
            width: 240px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .10);
            display: none;
            user-select: none;
        }

        .datepicker-popup.open {
            display: block;
        }

        .dp-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .dp-nav {
            width: 26px;
            height: 26px;
            border-radius: var(--r-md);
            border: 1px solid var(--border);
            background: var(--bg-secondary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-sec);
            font-size: 14px;
            transition: background .1s;
        }

        .dp-nav:hover {
            background: var(--green-light);
            color: var(--green);
        }

        .dp-month-year {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            cursor: pointer;
            padding: 2px 6px;
            border-radius: var(--r-md);
            transition: background .1s;
        }

        .dp-month-year:hover {
            background: var(--bg-secondary);
        }

        .dp-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 2px;
        }

        .dp-day-name {
            text-align: center;
            font-size: 10px;
            font-weight: 600;
            color: var(--text-ter);
            padding: 4px 0;
        }

        .dp-day {
            text-align: center;
            font-size: 12px;
            padding: 5px 0;
            border-radius: 6px;
            cursor: pointer;
            color: var(--text-primary);
            transition: background .1s, color .1s;
        }

        .dp-day:hover {
            background: var(--green-light);
            color: var(--green);
        }

        .dp-day.today {
            font-weight: 700;
            color: var(--green);
        }

        .dp-day.selected {
            background: var(--green);
            color: #fff !important;
        }

        .dp-day.other-month {
            color: var(--text-ter);
        }

        .dp-month-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 4px;
            margin-top: 4px;
        }

        .dp-month-item {
            text-align: center;
            font-size: 12px;
            padding: 6px 4px;
            border-radius: 6px;
            cursor: pointer;
            color: var(--text-primary);
            transition: background .1s;
        }

        .dp-month-item:hover {
            background: var(--green-light);
            color: var(--green);
        }

        .dp-month-item.active {
            background: var(--green);
            color: #fff;
        }

        .dp-year-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 4px;
            margin-top: 4px;
            max-height: 160px;
            overflow-y: auto;
        }

        .dp-year-item {
            text-align: center;
            font-size: 12px;
            padding: 6px 4px;
            border-radius: 6px;
            cursor: pointer;
            color: var(--text-primary);
            transition: background .1s;
        }

        .dp-year-item:hover {
            background: var(--green-light);
            color: var(--green);
        }

        .dp-year-item.active {
            background: var(--green);
            color: #fff;
        }

        /* ══ Upload Modal ══ */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            backdrop-filter: blur(2px);
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-box {
            background: var(--bg-primary);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            width: 100%;
            max-width: 560px;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
            box-shadow: 0 8px 40px rgba(0, 0, 0, .18);
            animation: modal-in .18s ease;
        }

        @keyframes modal-in {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px 16px;
            border-bottom: 1px solid var(--border);
        }

        .modal-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-header-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--green-light);
            border: 1px solid #c0dd97;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .modal-header-icon svg {
            color: var(--green-dark, #27500A);
        }

        .modal-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .modal-subtitle {
            font-size: 11px;
            color: var(--text-ter);
            margin-top: 1px;
        }

        .modal-close {
            width: 30px;
            height: 30px;
            border-radius: var(--r-md);
            border: 1px solid var(--border);
            background: var(--bg-secondary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-ter);
            transition: all .12s;
            flex-shrink: 0;
        }

        .modal-close:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #991b1b;
        }

        .modal-body {
            padding: 20px 24px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            background: var(--bg-secondary);
            border-radius: 0 0 var(--r-lg) var(--r-lg);
        }

        /* Upload trigger button */
        .btn-upload-trigger {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 32px;
            padding: 0 14px;
            border-radius: var(--r-md);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid var(--green);
            background: var(--green);
            color: #fff;
            transition: all .12s;
            white-space: nowrap;
        }

        .btn-upload-trigger:hover {
            background: var(--green-dark);
            border-color: var(--green-dark);
        }

        .header-divider {
            width: 1px;
            height: 20px;
            background: var(--border);
            flex-shrink: 0;
        }
    </style>
@endpush

@section('content')
    <div style="padding:24px 28px;">

        {{-- Page header --}}
        <div
            style="margin-bottom:20px; display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap;">
            <div>
                <div class="page-title">Import Data LTP</div>
                <div class="page-sub">Kelola dan akses dokumen hasil uji LTP.</div>
            </div>
            <button type="button" class="btn-upload-trigger" id="btn-open-upload">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M9 16h6v-6h4l-7-7-7 7h4v6zm-4 2h14v2H5v-2z" />
                </svg>
                Upload Dataset
            </button>
        </div>

        @if ($errors->any())
            <div class="info-box error" style="margin-bottom:14px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                </svg>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        {{-- ══ TABEL DOKUMEN ══ --}}
        <div class="doc-section">
            <div class="doc-section-header">
                <div class="doc-header-left">
                    <div class="doc-header-icon">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm4 18H6V4h7v5h5v11z" />
                        </svg>
                    </div>
                    <div>
                        <div class="doc-header-title">
                            Daftar Dokumen Tersedia
                            @if (isset($imports) && count($imports) > 0)
                                <span class="doc-count-pill">{{ count($imports) }}</span>
                            @endif
                        </div>
                        <div class="doc-header-sub">File yang telah diimport dan siap diunduh</div>
                    </div>
                </div>

                <div class="header-divider"></div>

                {{-- Filter --}}
                <form method="GET" action="{{ url()->current() }}" id="filter-form"
                    style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    <select name="bulan" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Bulan</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ sprintf('%02d', $m) }}"
                                {{ request('bulan') == sprintf('%02d', $m) ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                    <select name="tahun" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Tahun</option>
                        @foreach (range(date('Y'), date('Y') - 4) as $y)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>
                                {{ $y }}</option>
                        @endforeach
                    </select>
                    @if (request('bulan') || request('tahun'))
                        <a href="{{ url()->current() }}" class="btn-reset">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                            </svg>
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            @if (isset($imports) && count($imports) > 0)
                <div style="overflow-x:auto;">
                    <table class="doc-table">
                        <thead>
                            <tr>
                                <th>File</th>
                                <th>Rentang Tanggal</th>
                                <th>Ukuran</th>
                                <th>Diupload</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($imports as $imp)
                                <tr>
                                    <td>
                                        <div class="file-cell">
                                            <div class="file-cell-ico">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                                    <path
                                                        d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm4 18H6V4h7v5h5v11z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="file-cell-name" title="{{ $imp->original_name }}">
                                                    {{ $imp->original_name }}
                                                </div>
                                                <div class="file-cell-ext">
                                                    {{ strtoupper(pathinfo($imp->original_name, PATHINFO_EXTENSION)) }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($imp->date_range)
                                            <span class="date-pill">{{ $imp->date_range }}</span>
                                        @else
                                            <span style="color:var(--text-ter); font-size:12px;">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span style="font-size:13px; font-weight:500; color:var(--text-primary);">
                                            {{ $imp->size_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="time-main">
                                            {{ \Carbon\Carbon::parse($imp->created_at)->format('d M Y') }}</div>
                                        <div class="time-sub">{{ \Carbon\Carbon::parse($imp->created_at)->format('H:i') }}
                                        </div>
                                    </td>
                                    <td>
                                        @if ($imp->status === 'ok')
                                            <span class="badge badge-ok">Berhasil</span>
                                        @else
                                            <span class="badge badge-err">Error</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="display:flex; align-items:center; justify-content:flex-end; gap:6px;">
                                            {{-- Download --}}
                                            <form method="POST" action="{{ route('ltp.download') }}"
                                                style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="import_id" value="{{ $imp->id }}">
                                                <input type="hidden" name="jenis" value="by_import">
                                                <button type="submit" class="btn-dl">
                                                    <svg width="12" height="12" viewBox="0 0 24 24"
                                                        fill="currentColor">
                                                        <path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z" />
                                                    </svg>
                                                    Download
                                                </button>
                                            </form>
                                            {{-- Hapus --}}
                                            <form action="{{ route('ltp.import.delete', $imp->id) }}" method="POST"
                                                class="form-del" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn-del btn-del-trigger">
                                                    <svg width="12" height="12" viewBox="0 0 24 24"
                                                        fill="currentColor">
                                                        <path
                                                            d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"
                            style="color:var(--text-ter)">
                            <path d="M9 16h6v-6h4l-7-7-7 7h4v6zm-4 2h14v2H5v-2z" />
                        </svg>
                    </div>
                    <div class="empty-title">Belum ada file yang diimport</div>
                    <div style="font-size:12px;">Klik tombol <strong>Upload Dataset</strong> di pojok kanan atas untuk
                        memulai.</div>
                </div>
            @endif
        </div>

    </div>{{-- /container --}}


    {{-- ══ MODAL UPLOAD ══ --}}
    <div class="modal-overlay" id="upload-modal">
        <div class="modal-box">
            <div class="modal-header">
                <div class="modal-header-left">
                    <div class="modal-header-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M9 16h6v-6h4l-7-7-7 7h4v6zm-4 2h14v2H5v-2z" />
                        </svg>
                    </div>
                    <div>
                        <div class="modal-title">Upload File Dataset</div>
                        <div class="modal-subtitle">CSV, XLSX, atau XLS — maks. 10 MB</div>
                    </div>
                </div>
                <button type="button" class="modal-close" id="btn-close-modal">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('ltp.import.store') }}" enctype="multipart/form-data"
                id="import-form">
                @csrf

                <div class="modal-body">

                    {{-- Drop zone --}}
                    <div class="drop-zone" id="drop-zone">
                        <input type="file" name="dataset_file" id="file-input" accept=".csv,.xlsx,.xls" required>
                        <div class="drop-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm4 18H6V4h7v5h5v11z" />
                            </svg>
                        </div>
                        <div class="drop-title">Seret file ke sini, atau klik untuk pilih</div>
                        <div class="drop-subtitle">Ukuran maksimal 10 MB</div>
                        <div class="drop-formats">
                            <span class="format-badge csv">CSV</span>
                            <span class="format-badge xlsx">XLSX</span>
                            <span class="format-badge xls">XLS</span>
                        </div>
                    </div>

                    <div class="file-preview" id="file-preview">
                        <div class="file-preview-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"
                                style="color:var(--green)">
                                <path
                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm4 18H6V4h7v5h5v11z" />
                            </svg>
                        </div>
                        <div class="file-preview-info">
                            <div class="file-preview-name" id="preview-name">—</div>
                            <div class="file-preview-size" id="preview-size">—</div>
                        </div>
                        <button type="button" class="file-preview-remove" id="remove-file">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                            </svg>
                        </button>
                    </div>

                    <div style="height:1px; background:var(--border); margin:18px 0;"></div>

                    {{-- Rentang Tanggal --}}
                    <div
                        style="font-size:12px; font-weight:600; color:var(--text-sec); margin-bottom:12px; display:flex; align-items:center; gap:7px;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"
                            style="color:var(--green)">
                            <path
                                d="M19 3h-1V1h-2v2H8V1H6v2H5a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm0 18H5V8h14v13z" />
                        </svg>
                        Rentang Tanggal Dataset
                    </div>

                    <div class="date-row">
                        <div style="display:flex; flex-direction:column; gap:6px;">
                            <label style="font-size:12px; font-weight:600; color:var(--text-sec);">
                                Tanggal Awal <span style="color:#dc2626">*</span>
                            </label>
                            <div class="date-input-wrap">
                                <button type="button" class="btn-calendar" id="btn-cal-awal" title="Pilih tanggal">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M19 3h-1V1h-2v2H8V1H6v2H5a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm0 18H5V8h14v13z" />
                                    </svg>
                                </button>
                                <input type="text" name="tanggal_awal" id="tanggal_awal" class="tanggal-input"
                                    placeholder="DD/MM/YYYY" autocomplete="off" maxlength="10" required
                                    value="{{ old('tanggal_awal') }}">
                            </div>
                            <span style="font-size:11px; color:var(--text-ter);">Tanggal pertama dalam file laporan.</span>
                        </div>

                        <div style="display:flex; flex-direction:column; gap:6px;">
                            <label style="font-size:12px; font-weight:600; color:var(--text-sec);">
                                Tanggal Akhir <span style="color:#dc2626">*</span>
                            </label>
                            <div class="date-input-wrap">
                                <button type="button" class="btn-calendar" id="btn-cal-akhir" title="Pilih tanggal">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M19 3h-1V1h-2v2H8V1H6v2H5a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm0 18H5V8h14v13z" />
                                    </svg>
                                </button>
                                <input type="text" name="tanggal_akhir" id="tanggal_akhir" class="tanggal-input"
                                    placeholder="DD/MM/YYYY" autocomplete="off" maxlength="10" required
                                    value="{{ old('tanggal_akhir') }}">
                            </div>
                            <span id="error-logika" style="font-size:11px; color:#dc2626; display:none; font-weight:500;">
                                Tanggal akhir harus setelah atau sama dengan tanggal awal.
                            </span>
                            <span style="font-size:11px; color:var(--text-ter);">Tanggal terakhir dalam file
                                laporan.</span>
                        </div>
                    </div>

                    <div class="progress-wrap" id="progress-wrap" style="margin-top:16px;">
                        <div class="progress-label"><span>Mengupload...</span><span id="progress-pct">0%</span></div>
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" id="progress-fill"></div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn" id="btn-cancel-modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-import" disabled>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M9 16h6v-6h4l-7-7-7 7h4v6zm-4 2h14v2H5v-2z" />
                        </svg>
                        Import Dataset
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- Datepicker Popup --}}
    <div class="datepicker-popup" id="datepicker-popup">
        <div class="dp-header">
            <button type="button" class="dp-nav" id="dp-prev">&#8249;</button>
            <span class="dp-month-year" id="dp-month-year-label"></span>
            <button type="button" class="dp-nav" id="dp-next">&#8250;</button>
        </div>
        <div id="dp-body"></div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ── Modal ──
            const modal = document.getElementById('upload-modal');
            const btnOpen = document.getElementById('btn-open-upload');
            const btnClose = document.getElementById('btn-close-modal');
            const btnCancel = document.getElementById('btn-cancel-modal');

            function openModal() {
                modal.classList.add('open');
                document.body.style.overflow = 'hidden';
            }

            function closeModal() {
                modal.classList.remove('open');
                document.body.style.overflow = '';
            }

            btnOpen.addEventListener('click', openModal);
            btnClose.addEventListener('click', closeModal);
            btnCancel.addEventListener('click', closeModal);
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });

            @if ($errors->any())
                openModal();
            @endif

            // ── File Handling ──
            const dropZone = document.getElementById('drop-zone');
            const fileInput = document.getElementById('file-input');
            const preview = document.getElementById('file-preview');
            const previewName = document.getElementById('preview-name');
            const previewSize = document.getElementById('preview-size');
            const removeBtn = document.getElementById('remove-file');
            const btnImport = document.getElementById('btn-import');
            const form = document.getElementById('import-form');
            const tanggalAwal = document.getElementById('tanggal_awal');
            const tanggalAkhir = document.getElementById('tanggal_akhir');

            function formatBytes(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
            }

            function applyMask(input) {
                input.addEventListener('input', function() {
                    let val = this.value.replace(/\D/g, '').slice(0, 8);
                    if (val.length >= 5) val = val.slice(0, 2) + '/' + val.slice(2, 4) + '/' + val.slice(4);
                    else if (val.length >= 3) val = val.slice(0, 2) + '/' + val.slice(2);
                    this.value = val;
                    checkReady();
                });
            }
            applyMask(tanggalAwal);
            applyMask(tanggalAkhir);

            function parseDate(str) {
                const m = str.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
                if (!m) return null;
                const [, dd, mm, yyyy] = m;
                const d = new Date(+yyyy, +mm - 1, +dd);
                if (d.getFullYear() !== +yyyy || d.getMonth() !== +mm - 1 || d.getDate() !== +dd) return null;
                return d;
            }

            function checkReady() {
                const hasFile = fileInput.files.length > 0;
                const errorEl = document.getElementById('error-logika');
                const dateAwal = parseDate(tanggalAwal.value);
                const dateAkhir = parseDate(tanggalAkhir.value);
                let isLogicValid = true;

                tanggalAwal.classList.toggle('invalid', tanggalAwal.value.length === 10 && !dateAwal);
                tanggalAkhir.classList.toggle('invalid', tanggalAkhir.value.length === 10 && !dateAkhir);

                if (dateAwal && dateAkhir) {
                    if (dateAkhir < dateAwal) {
                        isLogicValid = false;
                        tanggalAkhir.classList.add('invalid');
                        errorEl.textContent = 'Tanggal akhir harus setelah atau sama dengan tanggal awal.';
                        errorEl.style.display = 'block';
                    } else {
                        const dayDiff = Math.round((dateAkhir - dateAwal) / 86400000) + 1;
                        if (dayDiff > 31) {
                            isLogicValid = false;
                            tanggalAkhir.classList.add('invalid');
                            errorEl.textContent =
                                `Rentang tanggal tidak boleh lebih dari 1 bulan (Terdeteksi: ${dayDiff} hari).`;
                            errorEl.style.display = 'block';
                        } else {
                            tanggalAkhir.classList.remove('invalid');
                            errorEl.style.display = 'none';
                        }
                    }
                } else {
                    errorEl.style.display = 'none';
                }

                btnImport.disabled = !(hasFile && dateAwal && dateAkhir && isLogicValid);
            }

            // ── Datepicker ──
            const popup = document.getElementById('datepicker-popup');
            const dpLabel = document.getElementById('dp-month-year-label');
            const dpBody = document.getElementById('dp-body');
            const dpPrev = document.getElementById('dp-prev');
            const dpNext = document.getElementById('dp-next');
            let dpTarget = null,
                dpView = 'days',
                dpYear = 2025,
                dpMonth = 0;
            const HARI = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
                'Oktober', 'November', 'Desember'
            ];

            function openPicker(inputEl) {
                dpTarget = inputEl;
                const val = parseDate(inputEl.value),
                    now = new Date();
                dpYear = val ? val.getFullYear() : now.getFullYear();
                dpMonth = val ? val.getMonth() : now.getMonth();
                dpView = 'days';
                renderPicker();

                const rect = inputEl.closest('.date-input-wrap').getBoundingClientRect();
                const popupH = 280;
                const spaceBelow = window.innerHeight - rect.bottom;
                const spaceAbove = rect.top;

                let left = rect.left;
                if (left + 240 > window.innerWidth) left = window.innerWidth - 248;
                if (left < 4) left = 4;

                let top;
                if (spaceBelow >= popupH || spaceBelow >= spaceAbove) top = rect.bottom + 4;
                else {
                    top = rect.top - popupH - 4;
                    if (top < 4) top = 4;
                }

                popup.style.top = top + 'px';
                popup.style.left = left + 'px';
                popup.classList.add('open');
            }

            function closePicker() {
                popup.classList.remove('open');
                dpTarget = null;
            }

            function renderPicker() {
                if (dpView === 'days') renderDays();
                if (dpView === 'months') renderMonths();
                if (dpView === 'years') renderYears();
            }

            function renderDays() {
                dpLabel.textContent = BULAN[dpMonth] + ' ' + dpYear;
                const today = new Date(),
                    selVal = dpTarget ? parseDate(dpTarget.value) : null;
                const firstDay = new Date(dpYear, dpMonth, 1).getDay();
                const daysInMonth = new Date(dpYear, dpMonth + 1, 0).getDate();
                let html = '<div class="dp-grid">';
                HARI.forEach(h => html += `<div class="dp-day-name">${h}</div>`);
                for (let i = 0; i < firstDay; i++) {
                    const d = new Date(dpYear, dpMonth, -firstDay + i + 1);
                    html += `<div class="dp-day other-month">${d.getDate()}</div>`;
                }
                for (let d = 1; d <= daysInMonth; d++) {
                    const cur = new Date(dpYear, dpMonth, d);
                    const isTod = cur.toDateString() === today.toDateString();
                    const isSel = selVal && cur.toDateString() === selVal.toDateString();
                    let cls = 'dp-day' + (isSel ? ' selected' : isTod ? ' today' : '');
                    html += `<div class="${cls}" data-d="${d}">${d}</div>`;
                }
                html += '</div>';
                dpBody.innerHTML = html;
                dpBody.querySelectorAll('.dp-day[data-d]').forEach(el => {
                    el.addEventListener('click', function() {
                        const d = parseInt(this.dataset.d);
                        dpTarget.value =
                            `${String(d).padStart(2,'0')}/${String(dpMonth+1).padStart(2,'0')}/${dpYear}`;
                        dpTarget.dispatchEvent(new Event('input'));
                        checkReady();
                        closePicker();
                    });
                });
            }

            function renderMonths() {
                dpLabel.textContent = String(dpYear);
                const selVal = dpTarget ? parseDate(dpTarget.value) : null;
                let html = '<div class="dp-month-grid">';
                BULAN.forEach((b, i) => {
                    const isAct = selVal && selVal.getMonth() === i && selVal.getFullYear() === dpYear;
                    html +=
                        `<div class="dp-month-item${isAct?' active':''}" data-m="${i}">${b.slice(0,3)}</div>`;
                });
                dpBody.innerHTML = html + '</div>';
                dpBody.querySelectorAll('.dp-month-item').forEach(el => {
                    el.addEventListener('click', function() {
                        dpMonth = parseInt(this.dataset.m);
                        dpView = 'days';
                        renderPicker();
                    });
                });
            }

            function renderYears() {
                dpLabel.textContent = 'Pilih Tahun';
                const selVal = dpTarget ? parseDate(dpTarget.value) : null;
                let html = '<div class="dp-year-grid">';
                for (let y = dpYear - 10; y <= dpYear + 10; y++) {
                    const isAct = selVal && selVal.getFullYear() === y;
                    html += `<div class="dp-year-item${isAct?' active':''}" data-y="${y}">${y}</div>`;
                }
                dpBody.innerHTML = html + '</div>';
                dpBody.querySelectorAll('.dp-year-item').forEach(el => {
                    el.addEventListener('click', function() {
                        dpYear = parseInt(this.dataset.y);
                        dpView = 'months';
                        renderPicker();
                    });
                });
            }

            dpPrev.addEventListener('click', function() {
                if (dpView === 'days') {
                    dpMonth--;
                    if (dpMonth < 0) {
                        dpMonth = 11;
                        dpYear--;
                    }
                } else if (dpView === 'months') dpYear--;
                else dpYear -= 10;
                renderPicker();
            });
            dpNext.addEventListener('click', function() {
                if (dpView === 'days') {
                    dpMonth++;
                    if (dpMonth > 11) {
                        dpMonth = 0;
                        dpYear++;
                    }
                } else if (dpView === 'months') dpYear++;
                else dpYear += 10;
                renderPicker();
            });
            dpLabel.addEventListener('click', function() {
                if (dpView === 'days') dpView = 'months';
                else if (dpView === 'months') dpView = 'years';
                renderPicker();
            });

            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-calendar');
                if (btn) {
                    e.stopPropagation();
                    e.preventDefault();
                    const inputEl = document.getElementById(btn.id === 'btn-cal-awal' ? 'tanggal_awal' :
                        'tanggal_akhir');
                    if (popup.classList.contains('open') && dpTarget === inputEl) closePicker();
                    else openPicker(inputEl);
                    return;
                }
                if (!popup.contains(e.target)) closePicker();
            });

            // ── File Input ──
            function showFile(file) {
                previewName.textContent = file.name;
                previewSize.textContent = formatBytes(file.size) + ' · ' + file.name.split('.').pop().toUpperCase();
                preview.classList.add('visible');
                checkReady();
            }

            function clearFile() {
                fileInput.value = '';
                preview.classList.remove('visible');
                checkReady();
            }

            fileInput.addEventListener('change', function() {
                if (this.files.length) showFile(this.files[0]);
            });
            removeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                clearFile();
            });

            ['dragenter', 'dragover'].forEach(ev => {
                dropZone.addEventListener(ev, function(e) {
                    e.preventDefault();
                    dropZone.classList.add('dragover');
                });
            });
            ['dragleave', 'drop'].forEach(ev => {
                dropZone.addEventListener(ev, function(e) {
                    e.preventDefault();
                    dropZone.classList.remove('dragover');
                });
            });
            dropZone.addEventListener('drop', function(e) {
                const files = e.dataTransfer.files;
                if (files.length) {
                    fileInput.files = files;
                    showFile(files[0]);
                }
            });

            form.addEventListener('submit', function() {
                document.getElementById('progress-wrap').classList.add('visible');
                btnImport.disabled = true;
                let pct = 0;
                const fill = document.getElementById('progress-fill');
                const pctLabel = document.getElementById('progress-pct');
                setInterval(function() {
                    pct = Math.min(pct + Math.random() * 15, 90);
                    fill.style.width = pct + '%';
                    pctLabel.textContent = Math.round(pct) + '%';
                }, 200);
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
            });
        });
    </script>
@endpush
