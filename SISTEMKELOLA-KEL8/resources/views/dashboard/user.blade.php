@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')
<div class="dash-page">

    <div class="dash-hello">
        <h1>Halo, {{ auth()->user()->name }} 👋</h1>
        <p>Temukan workshop dan kelola tiketmu di sini.</p>
    </div>

    <div class="dash-stats">
        <div class="dash-stat"><span class="dash-num">{{ $totalEvent }}</span><span class="dash-label">Event tersedia</span></div>
        <div class="dash-stat"><span class="dash-num">{{ $totalTiket }}</span><span class="dash-label">Jenis tiket</span></div>
    </div>

    <div class="dash-actions">
        <a href="{{ route('events.index') }}" class="ef-btn ef-btn-primary">Lihat Event</a>
        <a href="{{ route('tiket.saya') }}" class="ef-btn ef-btn-secondary">Tiket Saya</a>
    </div>

    <div class="dash-section-head">
        <h2>Event Terbaru</h2>
        <a href="{{ route('events.index') }}">Lihat semua</a>
    </div>

    <div class="el-grid">
        @forelse($eventTerbaru as $event)
            <div class="el-card">
                <div class="el-banner"><span class="el-badge">{{ $event->kategori }}</span></div>
                <div class="el-body">
                    <h3>{{ $event->judul_event }}</h3>
                    <p class="el-desc">{{ \Illuminate\Support\Str::limit($event->deskripsi, 90) }}</p>
                    <a href="{{ route('events.show', $event->id) }}" class="ef-btn ef-btn-primary" style="margin-top:auto;">Lihat Detail &amp; Tiket</a>
                </div>
            </div>
        @empty
            <p>Belum ada event.</p>
        @endforelse
    </div>

</div>
@endsection