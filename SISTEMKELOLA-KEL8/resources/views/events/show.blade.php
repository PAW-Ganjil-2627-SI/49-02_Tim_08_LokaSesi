@extends('layouts.app')

@section('title', $event->judul_event)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')
<div class="event-form-page" style="max-width: 960px;">

    <div class="ef-header" style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
        <div>
            <span class="el-badge">{{ $event->kategori }}</span>
            <h1 style="margin-top:8px;">{{ $event->judul_event }}</h1>
            <p>{{ $event->deskripsi }}</p>
        </div>
        <a href="{{ route('events.index') }}" class="ef-btn ef-btn-secondary">← Kembali ke Event</a>
    </div>

    <div class="ef-card" style="margin-bottom:20px;">
        <h3>Informasi Pelaksanaan</h3>
        <p><strong>Tanggal:</strong> {{ $event->rentang_tanggal }}</p>
        <p><strong>Waktu:</strong> {{ $event->waktu_label }} ({{ $event->durasi_sesi }} menit)</p>
        <p><strong>Tempat:</strong> {{ $event->tempat }}</p>
        <p><strong>Alamat:</strong> {{ $event->alamat }}</p>
        <div style="margin-top:12px;">
            <strong>Silabus:</strong>
            <p style="white-space:pre-line; margin-top:4px;">{{ $event->silabus }}</p>
        </div>
    </div>

    <div class="ef-card" style="margin-bottom:20px;">
        <h3>Pembicara (Speaker)</h3>
        @if($event->speakers->count())
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:14px; margin-top:12px;">
                @foreach($event->speakers as $spk)
                    <div style="border:1px solid #e5e7eb; border-radius:10px; padding:14px;">
                        <strong>{{ $spk->nama }}</strong>
                        <div style="font-size:14px; color:#4b5563; margin-top:4px;">{{ $spk->keahlian }}</div>
                        <div style="font-size:13px; color:#6b7280; margin-top:2px;">{{ $spk->institusi }}</div>
                        @if($spk->portofolio)
                            <div style="margin-top:8px;">
                                <a href="{{ $spk->portofolio }}" target="_blank" rel="noopener">Lihat Portofolio ↗</a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p style="color:#6b7280; margin-top:8px;">Data pembicara untuk event ini belum ditambahkan.</p>
        @endif
    </div>

    <div class="ef-card">
        <h3>Pilih Jenis Tiket</h3>
        @if($event->tikets->count())
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:14px; margin-top:12px;">
                @foreach($event->tikets as $tiket)
                    <div style="border:1px solid #e5e7eb; border-radius:10px; padding:16px; display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
                        <div>
                            <div style="font-weight:700; font-size:16px;">{{ $tiket->tipe_tiket }}</div>
                            <div style="font-size:18px; font-weight:700; margin:6px 0;">
                                Rp {{ number_format($tiket->harga, 0, ',', '.') }}
                            </div>
                            <div style="font-size:13px; color:#4b5563;">Sisa kuota: {{ $tiket->kuota }}</div>
                            <p style="font-size:14px; margin-top:8px;">{{ $tiket->benefit }}</p>
                        </div>

                        @if($tiket->kuota > 0)
                            <a href="{{ route('tiket.form_beli', $tiket->id_tiket) }}" class="ef-btn ef-btn-primary" style="text-align:center;">
                                Beli Tiket
                            </a>
                        @else
                            <span class="ef-btn ef-btn-secondary" style="text-align:center; opacity:0.6; pointer-events:none;">
                                Kuota Habis
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p style="color:#6b7280; margin-top:8px;">Tiket untuk event ini belum tersedia.</p>
        @endif
    </div>

</div>
@endsection