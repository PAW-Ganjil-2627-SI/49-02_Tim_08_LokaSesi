@extends('layouts.app')

@section('title', 'Tiket Saya')

@push('styles')
<style>
    .ts-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-bottom: 28px; }
    .ts-title { font-size: 2rem; font-weight: 700; color: #1e1b4b; margin: 0 0 4px; }
    .ts-sub { color: #6b7280; margin: 0; }
    .ts-katalog {
        background: #4f46e5; color: #fff; text-decoration: none; font-weight: 600;
        padding: 12px 22px; border-radius: 12px; transition: .15s;
    }
    .ts-katalog:hover { background: #4338ca; color: #fff; }

    .ts-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; }

    .ts-card {
        background: #fff; border-radius: 20px; overflow: hidden;
        box-shadow: 0 4px 20px rgba(30, 27, 75, .08);
        display: flex; flex-direction: column;
    }
    .ts-cover {
        background: linear-gradient(135deg, #c7d2fe, #a5b4fc);
        padding: 22px 24px; position: relative;
    }
    .ts-cover small { color: #4338ca; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; font-size: .72rem; }
    .ts-cover h3 { margin: 4px 0 0; font-size: 1.5rem; font-weight: 700; color: #1e1b4b; }
    .ts-event { font-size: .9rem; font-weight: 600; color: #312e81; margin-top: 4px; }
    .ts-qty {
        position: absolute; top: 18px; right: 18px;
        background: #fff; color: #4f46e5; font-weight: 600;
        font-size: .8rem; padding: 6px 14px; border-radius: 999px;
    }
    .ts-body { padding: 8px 24px 12px; flex: 1; }
    .ts-row {
        display: flex; justify-content: space-between; gap: 16px;
        padding: 12px 0; border-bottom: 1px dashed #e5e7eb; font-size: .95rem;
    }
    .ts-row:last-child { border-bottom: 0; }
    .ts-label { color: #6b7280; }
    .ts-value { font-weight: 600; color: #1e1b4b; text-align: right; }
    .ts-total { color: #4f46e5; font-size: 1.05rem; }

    .ts-actions { display: flex; gap: 10px; padding: 14px 24px 22px; background: #fafaff; border-top: 1px solid #eef0f4; }
    .ts-btn {
        flex: 1; padding: 11px; border-radius: 12px; font: inherit; font-size: .9rem; font-weight: 600;
        cursor: pointer; transition: .15s;
    }
    .ts-lokasi { background: #1e1b4b; color: #fff; border: 1px solid #1e1b4b; }
    .ts-lokasi:hover { background: #312e81; }
    .ts-batal { background: #fff; color: #dc2626; border: 1px solid #fecaca; }
    .ts-batal:hover { background: #fef2f2; border-color: #fca5a5; }

    .ts-empty {
        background: #fff; border-radius: 20px; padding: 56px 24px; text-align: center;
        box-shadow: 0 4px 20px rgba(30, 27, 75, .08); color: #6b7280;
    }
    .ts-empty h4 { color: #1e1b4b; font-weight: 700; margin-bottom: 8px; }

    /* Modal */
    .ts-overlay {
        display: none; position: fixed; inset: 0; z-index: 2000;
        background: rgba(30, 27, 75, .55); justify-content: center; align-items: center; padding: 20px;
    }
    .ts-overlay.active { display: flex; }
    .ts-modal {
        background: #fff; border-radius: 20px; width: 100%; max-width: 440px; padding: 28px;
        box-shadow: 0 20px 50px rgba(0,0,0,.25);
    }
    .ts-modal h3 { margin: 0 0 8px; font-size: 1.25rem; font-weight: 700; color: #1e1b4b; }
    .ts-note { font-size: .85rem; color: #6b7280; line-height: 1.5; margin: 0 0 18px; }
    .ts-detail { background: #f5f6ff; border-radius: 14px; padding: 8px 18px; margin-bottom: 18px; }
    .ts-detail p {
        margin: 0; padding: 10px 0; font-size: .9rem; color: #6b7280;
        display: flex; justify-content: space-between; gap: 16px; border-bottom: 1px dashed #dcdff5;
    }
    .ts-detail p:last-child { border-bottom: 0; }
    .ts-detail span { font-weight: 600; color: #1e1b4b; text-align: right; }
    .ts-modal-actions { display: flex; gap: 10px; }
    .ts-modal-actions form { flex: 1; margin: 0; }
    .ts-modal-actions .ts-btn, .ts-modal-actions form .ts-btn { width: 100%; padding: 13px; }
    .ts-tutup { background: #fff; color: #374151; border: 1px solid #d1d5db; }
    .ts-tutup:hover { background: #f3f4f6; }
    .ts-primary { background: #4f46e5; color: #fff; border: 0; }
    .ts-primary:hover { background: #4338ca; }
    .ts-danger { background: #dc2626; color: #fff; border: 0; }
    .ts-danger:hover { background: #b91c1c; }
</style>
@endpush

@section('content')
<div class="ts-head">
    <div>
        <h1 class="ts-title">Tiket Saya</h1>
        <p class="ts-sub">Halo, {{ \Illuminate\Support\Str::title(auth()->user()?->name) }}. Berikut riwayat pembelian tiketmu.</p>
    </div>
    <a href="{{ route('events.index') }}" class="ts-katalog">Lihat Event</a>
</div>

@if($transaksis->isEmpty())
    <div class="ts-empty">
        <h4>Belum ada tiket</h4>
        <p class="mb-0">Belum ada riwayat pembelian tiket. Yuk lihat event yang tersedia.</p>
    </div>
@else
    <div class="ts-grid">
        @foreach($transaksis as $t)
        @php
            $ev = $t->tiket?->event;
            $tglEvent = '-';
            if ($ev?->tanggal_mulai) {
                $tglMulai = \Carbon\Carbon::parse($ev->tanggal_mulai)->format('d M Y');
                $tglSelesai = $ev->tanggal_selesai ? \Carbon\Carbon::parse($ev->tanggal_selesai)->format('d M Y') : null;
                $tglEvent = ($tglSelesai && $tglSelesai !== $tglMulai) ? ($tglMulai . ' - ' . $tglSelesai) : $tglMulai;
            }
        @endphp
        <div class="ts-card">
            <div class="ts-cover">
                <small>Tipe Tiket</small>
                <h3>{{ $t->tiket->tipe_tiket }}</h3>
                <div class="ts-event">{{ $ev?->judul_event ?? 'Event belum terhubung' }}</div>
                <span class="ts-qty">{{ $t->jumlah_beli }} tiket</span>
            </div>

            <div class="ts-body">
                <div class="ts-row">
                    <span class="ts-label">Benefit</span>
                    <span class="ts-value">{{ $t->tiket->benefit }}</span>
                </div>
                <div class="ts-row">
                    <span class="ts-label">Total Harga</span>
                    <span class="ts-value ts-total">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</span>
                </div>
                <div class="ts-row">
                    <span class="ts-label">Tanggal Beli</span>
                    <span class="ts-value">{{ $t->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>

            <div class="ts-actions">
                <button type="button" class="ts-btn ts-lokasi"
                    data-judul="{{ $ev?->judul_event ?? 'Event belum terhubung' }}"
                    data-tipe="{{ $t->tiket->tipe_tiket }}"
                    data-jumlah="{{ $t->jumlah_beli }} Tiket"
                    data-tanggal="{{ $tglEvent }}"
                    data-waktu="{{ $ev?->waktu_mulai ? ($ev->waktu_mulai . ' WIB') : '-' }}"
                    data-tempat="{{ $ev?->tempat ?? '-' }}"
                    data-alamat="{{ $ev?->alamat ?? '-' }}"
                    onclick="bukaModalLokasi(this)">
                    Detail Event
                </button>

                <button type="button" class="ts-btn ts-batal"
                    data-url="{{ route('tiket.batal', $t->id) }}"
                    data-tipe="{{ $t->tiket->tipe_tiket }}"
                    data-jumlah="{{ $t->jumlah_beli }} Tiket"
                    data-total="Rp {{ number_format($t->total_harga, 0, ',', '.') }}"
                    onclick="bukaModalBatal(this)">
                    Batalkan Tiket
                </button>
            </div>
        </div>
        @endforeach
    </div>
@endif

{{-- Modal Detail Event --}}
<div id="modal-lokasi" class="ts-overlay" onclick="tutupLuarModal(event)">
    <div class="ts-modal">
        <h3>Detail Event</h3>
        <p class="ts-note">
            <span id="lokasi-judul">-</span> — Simpan informasi tempat dan jadwal pelaksanaan acara di bawah ini.
        </p>

        <div class="ts-detail">
            <p>Kategori Tiket <span id="lokasi-tipe">-</span></p>
            <p>Jumlah Tiket <span id="lokasi-jumlah">-</span></p>
            <p>Tanggal <span id="lokasi-tanggal">-</span></p>
            <p>Waktu <span id="lokasi-waktu">-</span></p>
            <p>Tempat <span id="lokasi-tempat">-</span></p>
            <p>Alamat <span id="lokasi-alamat">-</span></p>
        </div>

        <p class="ts-note">
            *Tunjukkan halaman Tiket Saya ini kepada petugas di meja registrasi ulang saat hari pelaksanaan.
        </p>

        <button type="button" class="ts-btn ts-primary" style="width:100%; padding:13px;" onclick="tutupModalLokasi()">Tutup</button>
    </div>
</div>

{{-- Modal Batalkan Tiket --}}
<div id="modal-batal" class="ts-overlay" onclick="tutupLuarModal(event)">
    <div class="ts-modal">
        <h3>Konfirmasi Pembatalan</h3>
        <p class="ts-note">
            Tindakan ini akan membatalkan tiket dan mengembalikan kuota ke katalog.
        </p>

        <div class="ts-detail">
            <p>Tipe Tiket <span id="modal-tipe"></span></p>
            <p>Jumlah <span id="modal-jumlah"></span></p>
            <p>Total Dana <span id="modal-total"></span></p>
        </div>

        <div class="ts-modal-actions">
            <button type="button" class="ts-btn ts-tutup" onclick="tutupModalBatal()">Tutup</button>
            <form id="form-batal" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="ts-btn ts-danger">Ya, Batalkan</button>
            </form>
        </div>
    </div>
</div>

<script>
    function bukaModalLokasi(btn) {
        document.getElementById('lokasi-judul').innerText = btn.dataset.judul;
        document.getElementById('lokasi-tipe').innerText = btn.dataset.tipe;
        document.getElementById('lokasi-jumlah').innerText = btn.dataset.jumlah;
        document.getElementById('lokasi-tanggal').innerText = btn.dataset.tanggal;
        document.getElementById('lokasi-waktu').innerText = btn.dataset.waktu;
        document.getElementById('lokasi-tempat').innerText = btn.dataset.tempat;
        document.getElementById('lokasi-alamat').innerText = btn.dataset.alamat;
        document.getElementById('modal-lokasi').classList.add('active');
    }

    function tutupModalLokasi() {
        document.getElementById('modal-lokasi').classList.remove('active');
    }

    function bukaModalBatal(btn) {
        document.getElementById('form-batal').action = btn.dataset.url;
        document.getElementById('modal-tipe').innerText = btn.dataset.tipe;
        document.getElementById('modal-jumlah').innerText = btn.dataset.jumlah;
        document.getElementById('modal-total').innerText = btn.dataset.total;
        document.getElementById('modal-batal').classList.add('active');
    }

    function tutupModalBatal() {
        document.getElementById('modal-batal').classList.remove('active');
    }

    function tutupLuarModal(e) {
        if (e.target.id === 'modal-lokasi') tutupModalLokasi();
        if (e.target.id === 'modal-batal') tutupModalBatal();
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            tutupModalLokasi();
            tutupModalBatal();
        }
    });
</script>
@endsection