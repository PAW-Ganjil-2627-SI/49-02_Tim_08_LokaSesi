@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')
<div class="dash-page">

    <div class="dash-hello dash-hello-row">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Ringkasan modul Event & Workshop.</p>
        </div>
        <a href="{{ route('events.create') }}" class="ef-btn ef-btn-primary">+ Tambah Event</a>
    </div>

    <div class="dash-stats dash-stats-4">
        <a href="{{ route('events.index') }}" class="dash-stat dash-stat-link">
            <span class="dash-num">{{ $totalEvent }}</span>
            <span class="dash-label">Event</span>
            <span class="dash-hint">{{ $totalEvent ? 'Kelola event' : 'Belum ada event' }}</span>
        </a>
        <a href="{{ route('speakers.index') }}" class="dash-stat dash-stat-link">
            <span class="dash-num">{{ $totalSpeaker }}</span>
            <span class="dash-label">Speaker</span>
            <span class="dash-hint">{{ $totalSpeaker ? 'Kelola speaker' : 'Belum ada speaker' }}</span>
        </a>
        <a href="{{ route('tiket.index') }}" class="dash-stat dash-stat-link">
            <span class="dash-num">{{ $totalTiket }}</span>
            <span class="dash-label">Jenis Tiket</span>
            <span class="dash-hint">{{ $totalTiket ? 'Kelola tiket' : 'Belum ada tiket' }}</span>
        </a>
        <a href="{{ route('peserta.index') }}" class="dash-stat dash-stat-link">
            <span class="dash-num">{{ $totalPeserta }}</span>
            <span class="dash-label">Peserta</span>
            <span class="dash-hint">{{ $totalPeserta ? 'Lihat data peserta' : 'Belum ada pendaftar' }}</span>
        </a>
    </div>

    <div class="dash-grid">

        <section class="dash-panel">
            <div class="dash-section-head">
                <h2>Ketersediaan tiket</h2>
                @if ($totalTiket)
                    <a href="{{ route('tiket.index') }}" class="dash-link">Kelola</a>
                @endif
            </div>
            @forelse ($daftarTiket as $tiket)
                <div class="dash-row">
                    <div>
                        <strong>{{ $tiket->tipe_tiket }}</strong>
                        <div class="dash-sub">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</div>
                    </div>
                    <div class="dash-sub">
                        Kuota {{ $tiket->kuota }} · Terjual {{ $terjual[$tiket->id_tiket] ?? 0 }}
                    </div>
                </div>
            @empty
                <p class="dash-empty">
                    Belum ada jenis tiket. Tambahkan tiket supaya peserta bisa mulai membeli.
                </p>
            @endforelse
        </section>

        <section class="dash-panel">
            <div class="dash-section-head">
                <h2>Transaksi terbaru</h2>
                @if ($transaksiTerbaru->isNotEmpty())
                    <a href="{{ route('admin.laporan') }}" class="dash-link">Lihat laporan</a>
                @endif
            </div>
            @forelse ($transaksiTerbaru as $trx)
                <div class="dash-row">
                    <div>
                        <strong>{{ $trx->tiket?->tipe_tiket ?? 'Tiket dihapus' }} × {{ $trx->jumlah_beli }}</strong>
                        <div class="dash-sub">
                            {{ $trx->user?->name ?? 'Pembeli' }} · {{ $trx->created_at?->diffForHumans() }}
                        </div>
                    </div>
                    <span class="dash-sub">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="dash-empty">
                    Belum ada transaksi. Pembelian tiket akan muncul di sini.
                </p>
            @endforelse
        </section>

    </div>

    <div class="dash-section-head"><h2>Pintasan</h2></div>
    <div class="dash-actions">
        <a href="{{ route('tiket.create') }}" class="ef-btn ef-btn-secondary">+ Tambah Tiket</a>
        <a href="{{ route('admin.laporan') }}" class="ef-btn ef-btn-secondary">Laporan Penjualan</a>
    </div>

</div>
@endsection