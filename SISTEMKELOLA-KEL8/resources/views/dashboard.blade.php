@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="page-header">
    <div>
        <h2>Halo, {{ Auth::user()?->name }} 👋</h2>
        <p class="text-muted mb-0">
            {{ Auth::user()?->role === 'admin'
                ? 'Kelola event, pembicara, tiket, dan peserta dari satu tempat.'
                : 'Lihat event, pilih tiket, dan lengkapi data pesertamu.' }}
        </p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card"><div class="card-body">
            <div class="stat-angka">{{ $totalEvent }}</div>
            <div class="stat-label">Event</div>
        </div></div>
    </div>
    @if(Auth::user()?->role === 'admin')
    <div class="col-6 col-md-3">
        <div class="card stat-card"><div class="card-body">
            <div class="stat-angka">{{ $totalSpeaker }}</div>
            <div class="stat-label">Speaker</div>
        </div></div>
    </div>
    @endif
    <div class="col-6 col-md-3">
        <div class="card stat-card"><div class="card-body">
            <div class="stat-angka">{{ $totalTiket }}</div>
            <div class="stat-label">Jenis Tiket</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card"><div class="card-body">
            <div class="stat-angka">{{ $totalPeserta }}</div>
            <div class="stat-label">Peserta</div>
        </div></div>
    </div>
</div>

<h5 class="mb-3">Menu Cepat</h5>
<div class="row g-3">
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('events.index') }}" class="card text-decoration-none h-100">
            <div class="card-body">
                <h5 class="card-title">Event</h5>
                <p class="card-text text-muted">
                    {{ Auth::user()?->role === 'admin'
                        ? 'Lihat dan kelola daftar event & workshop.'
                        : 'Lihat event, pembicara, lalu pilih dan beli tiket.' }}
                </p>
            </div>
        </a>
    </div>

    @if(Auth::user()?->role === 'admin')
        <div class="col-md-6 col-lg-3">
            <a href="{{ route('speakers.index') }}" class="card text-decoration-none h-100">
                <div class="card-body">
                    <h5 class="card-title">Speaker</h5>
                    <p class="card-text text-muted">Kelola data pembicara.</p>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('tiket.index') }}" class="card text-decoration-none h-100">
                <div class="card-body">
                    <h5 class="card-title">Tiket</h5>
                    <p class="card-text text-muted">Kelola katalog tiket event.</p>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('peserta.index') }}" class="card text-decoration-none h-100">
                <div class="card-body">
                    <h5 class="card-title">Peserta</h5>
                    <p class="card-text text-muted">Data dan biodata peserta.</p>
                </div>
            </a>
        </div>
    @else
        <div class="col-md-6 col-lg-3">
            <a href="{{ route('tiket.saya') }}" class="card text-decoration-none h-100">
                <div class="card-body">
                    <h5 class="card-title">Tiket Saya</h5>
                    <p class="card-text text-muted">Riwayat pembelian tiketmu.</p>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('peserta.index') }}" class="card text-decoration-none h-100">
                <div class="card-body">
                    <h5 class="card-title">Biodata Saya</h5>
                    <p class="card-text text-muted">Lengkapi dan lihat data pesertamu.</p>
                </div>
            </a>
        </div>
    @endif
</div>
@endsection