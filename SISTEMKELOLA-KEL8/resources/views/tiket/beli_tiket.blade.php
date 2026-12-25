@extends('layouts.app')

@section('title', 'Konfirmasi Pembelian')

@push('styles')
<style>
    .bt-wrap { max-width: 980px; margin: 0 auto; }
    .bt-title { font-size: 2rem; font-weight: 700; color: #1e1b4b; margin: 0 0 4px; }
    .bt-sub { color: #6b7280; margin: 0 0 28px; }

    .bt-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px; align-items: start; }

    .bt-card {
        background: #fff; border-radius: 20px;
        box-shadow: 0 4px 20px rgba(30, 27, 75, .08); overflow: hidden;
    }

    /* Detail tiket (kiri) */
    .bt-cover {
        background: linear-gradient(135deg, #c7d2fe, #a5b4fc);
        padding: 28px; position: relative;
    }
    .bt-cover small { color: #4338ca; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; }
    .bt-cover h2 { margin: 6px 0 0; font-size: 1.9rem; font-weight: 700; color: #1e1b4b; }
    .bt-kuota {
        position: absolute; top: 22px; right: 22px;
        background: #fff; color: #4f46e5; font-weight: 600;
        font-size: .8rem; padding: 6px 14px; border-radius: 999px;
    }
    .bt-detail { padding: 8px 28px 24px; }
    .bt-row {
        display: flex; justify-content: space-between; gap: 16px;
        padding: 16px 0; border-bottom: 1px dashed #e5e7eb;
    }
    .bt-row:last-child { border-bottom: 0; }
    .bt-label { color: #6b7280; }
    .bt-value { font-weight: 600; color: #1e1b4b; text-align: right; }

    /* Ringkasan (kanan) */
    .bt-ringkasan { padding: 24px 28px; position: sticky; top: 90px; }
    .bt-ringkasan h3 { margin: 0 0 18px; font-size: 1.15rem; font-weight: 700; color: #1e1b4b; }

    .bt-qty { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
    .bt-qty > span { font-weight: 600; color: #1e1b4b; }
    .bt-stepper { display: flex; align-items: center; background: #f5f6ff; border-radius: 12px; padding: 4px; }
    .bt-stepper button {
        width: 38px; height: 38px; border: 0; border-radius: 9px; background: #fff;
        color: #4f46e5; font-size: 1.25rem; font-weight: 700; cursor: pointer;
        box-shadow: 0 1px 3px rgba(0,0,0,.08); transition: .15s; line-height: 1;
    }
    .bt-stepper button:hover { background: #4f46e5; color: #fff; }
    .bt-stepper input {
        width: 52px; border: 0; background: transparent; text-align: center;
        font: inherit; font-weight: 700; font-size: 1.05rem; color: #1e1b4b;
        -moz-appearance: textfield;
    }
    .bt-stepper input::-webkit-outer-spin-button,
    .bt-stepper input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .bt-stepper input:focus { outline: none; }

    .bt-sum { display: flex; justify-content: space-between; color: #6b7280; margin-bottom: 10px; }
    .bt-sum b { color: #1e1b4b; }
    .bt-total {
        margin: 16px 0 20px; padding-top: 16px; border-top: 1px solid #eef0f4;
        display: flex; justify-content: space-between; align-items: center;
    }
    .bt-total span { font-weight: 600; color: #1e1b4b; }
    .bt-total strong { font-size: 1.7rem; color: #4f46e5; }

    .bt-btn {
        display: block; width: 100%; padding: 14px; border-radius: 12px;
        font: inherit; font-weight: 600; text-align: center; text-decoration: none;
        cursor: pointer; transition: .15s;
    }
    .bt-bayar { background: #4f46e5; color: #fff; border: 0; margin-bottom: 10px; }
    .bt-bayar:hover { background: #4338ca; color: #fff; }
    .bt-batal { background: #fff; color: #374151; border: 1px solid #d1d5db; }
    .bt-batal:hover { background: #f3f4f6; color: #374151; }

    @media (max-width: 800px) {
        .bt-grid { grid-template-columns: 1fr; }
        .bt-ringkasan { position: static; }
    }
</style>
@endpush

@section('content')
<div class="bt-wrap">
    <h1 class="bt-title">Konfirmasi Pembelian</h1>
    <p class="bt-sub">Periksa kembali detail tiket sebelum melanjutkan pembayaran.</p>

    <div class="bt-grid">
        {{-- Detail tiket --}}
        <div class="bt-card">
            <div class="bt-cover">
                <small>Tipe Tiket</small>
                <h2>{{ $tiket->tipe_tiket }}</h2>
                <span class="bt-kuota">Sisa {{ $tiket->kuota }} tiket</span>
            </div>
            <div class="bt-detail">
                <div class="bt-row">
                    <span class="bt-label">Benefit</span>
                    <span class="bt-value">{{ $tiket->benefit }}</span>
                </div>
                <div class="bt-row">
                    <span class="bt-label">Harga Satuan</span>
                    <span class="bt-value">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Ringkasan pembayaran --}}
        <form class="bt-card bt-ringkasan" action="{{ route('tiket.beli', $tiket->id_tiket) }}" method="POST">
            @csrf
            <h3>Ringkasan Pembayaran</h3>

            <div class="bt-qty">
                <span>Jumlah Tiket</span>
                <div class="bt-stepper">
                    <button type="button" id="kurang" aria-label="Kurangi">−</button>
                    <input type="number" id="jumlah_beli" name="jumlah_beli"
                           value="1" min="1" max="{{ $tiket->kuota }}" required>
                    <button type="button" id="tambah" aria-label="Tambah">+</button>
                </div>
            </div>

            <div class="bt-sum">
                <span>Harga satuan</span>
                <b>Rp {{ number_format($tiket->harga, 0, ',', '.') }}</b>
            </div>
            <div class="bt-sum">
                <span>Jumlah</span>
                <b>× <span id="qty-text">1</span></b>
            </div>

            <div class="bt-total">
                <span>Total Bayar</span>
                <strong>Rp <span id="total-harga">{{ number_format($tiket->harga, 0, ',', '.') }}</span></strong>
            </div>

            <button type="submit" class="bt-btn bt-bayar">Konfirmasi Bayar</button>
            <a href="{{ route('tiket.index') }}" class="bt-btn bt-batal">Batal</a>
        </form>
    </div>
</div>

<script>
    (function () {
        const harga = {{ (int) $tiket->harga }};
        const kuota = {{ (int) $tiket->kuota }};
        const input = document.getElementById('jumlah_beli');
        const totalEl = document.getElementById('total-harga');
        const qtyText = document.getElementById('qty-text');
        const fmt = new Intl.NumberFormat('id-ID');

        function clamp(n) {
            n = parseInt(n);
            if (isNaN(n) || n < 1) n = 1;
            if (n > kuota) n = kuota;
            return n;
        }

        function render(n) {
            qtyText.textContent = n;
            totalEl.textContent = fmt.format(harga * n);
        }

        function setQty(n) {
            n = clamp(n);
            input.value = n;
            render(n);
        }

        document.getElementById('kurang').addEventListener('click', () => setQty((parseInt(input.value) || 1) - 1));
        document.getElementById('tambah').addEventListener('click', () => setQty((parseInt(input.value) || 1) + 1));
        input.addEventListener('input', () => { if (input.value !== '') render(clamp(input.value)); });
        input.addEventListener('change', () => setQty(input.value));
    })();
</script>
@endsection
