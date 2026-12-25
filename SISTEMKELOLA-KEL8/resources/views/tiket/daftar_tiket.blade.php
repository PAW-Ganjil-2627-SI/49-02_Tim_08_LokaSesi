@extends('layouts.app')

@section('title', 'Tiket')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')

<div class="event-list-page">

    <div class="el-header">
        <div>
            <h1>Katalog Tiket</h1>
            <p>Pilih tiket yang sesuai untuk mengikuti event dan workshop.</p>
        </div>

        @if(Auth::user()?->role === 'admin')
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="{{ route('admin.laporan') }}" class="ef-btn ef-btn-secondary">Data Penjualan</a>
                <a href="{{ route('tiket.create') }}" class="ef-btn ef-btn-primary">+ Tambah Tiket</a>
            </div>
        @endif
    </div>

    @if($tikets->count())
        <div class="el-grid">
            @foreach($tikets as $tiket)
                <div class="el-card">

                    <div class="el-banner">
                        <span class="el-badge">{{ $tiket->tipe_tiket }}</span>
                    </div>

                    <div class="el-body">
                        <h3>Rp {{ number_format($tiket->harga, 0, ',', '.') }}</h3>

                        <div class="el-meta">
                            @if($tiket->kuota > 0)
                                <span>🎟 Sisa kuota: {{ $tiket->kuota }}</span>
                            @else
                                <span style="color:#dc2626;">Kuota habis</span>
                            @endif
                        </div>

                        <p class="el-desc" style="white-space:pre-line;">{{ $tiket->benefit }}</p>

                        @unless(Auth::user()?->role === 'admin')
                            @if($tiket->kuota > 0)
                                <a href="{{ route('tiket.form_beli', $tiket->id_tiket) }}"
                                   class="ef-btn ef-btn-primary" style="margin-top:auto;">
                                    @guest Masuk untuk Beli @else Beli Tiket @endguest
                                </a>
                            @endif
                        @endunless
                    </div>

                    @if(Auth::user()?->role === 'admin')
                        <div class="el-actions">
                            <a href="{{ route('tiket.edit', $tiket->id_tiket) }}" class="ef-btn ef-btn-secondary">Edit</a>

                            <form action="{{ route('tiket.destroy', $tiket->id_tiket) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus tiket ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ef-btn el-btn-danger">Hapus</button>
                            </form>
                        </div>
                    @endif

                </div>
            @endforeach
        </div>
    @else
        <div class="el-empty">Belum ada tiket yang tersedia.</div>
    @endif

</div>
@endsection