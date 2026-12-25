@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')

<div class="dash-page">

    <div class="dash-hello">
        <h1>Laporan Penjualan Tiket</h1>
        <p>Rekap transaksi pembelian tiket dari seluruh pengguna.</p>
    </div>

    <div class="dash-stats">
        <div class="dash-stat">
            <span class="dash-num">{{ $transaksis->count() }}</span>
            <span class="dash-label">Total transaksi</span>
        </div>
        <div class="dash-stat">
            <span class="dash-num">{{ $transaksis->sum('jumlah_beli') }}</span>
            <span class="dash-label">Tiket terjual</span>
        </div>
        <div class="dash-stat">
            <span class="dash-num">Rp {{ number_format($transaksis->sum('total_harga'), 0, ',', '.') }}</span>
            <span class="dash-label">Total pendapatan</span>
        </div>
    </div>

    <div class="dash-actions">
        <a href="{{ route('tiket.index') }}" class="ef-btn ef-btn-secondary">← Kembali ke Katalog</a>
    </div>

    <div class="dash-section-head"><h2>Riwayat Transaksi</h2></div>

    <div class="dash-table-wrap">
        <table class="dash-table">
            <thead>
                <tr>
                    <th>Nama Pembeli</th>
                    <th>Email Pembeli</th>
                    <th>Tipe Tiket</th>
                    <th style="text-align:right;">Jumlah Beli</th>
                    <th style="text-align:right;">Total Harga</th>
                    <th>Tanggal Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                    <tr>
                        <td>{{ $t->user?->name ?? '-' }}</td>
                        <td>{{ $t->user?->email ?? '-' }}</td>
                        <td>{{ $t->tiket?->tipe_tiket ?? '(tiket dihapus)' }}</td>
                        <td style="text-align:right;">{{ $t->jumlah_beli }}</td>
                        <td style="text-align:right;">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $t->created_at->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:#9ca3af; padding:28px;">
                            Belum ada tiket yang terjual.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection