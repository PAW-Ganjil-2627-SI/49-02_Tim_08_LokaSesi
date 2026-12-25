<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Tiket;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function index()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect()->route('events.index');
        }

        $tikets = Tiket::with('event')->orderBy('id_tiket', 'desc')->get();
        return view('tiket.daftar_tiket', compact('tikets'));
    }

    public function create()
    {
        $events = Event::orderBy('id', 'desc')->get();
        return view('tiket.form_tiket', compact('events'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipe_tiket' => 'required|string|max:100',
            'harga'      => 'required|numeric|min:0',
            'kuota'      => 'required|numeric|min:0',
            'benefit'    => 'required',
            'event_id'   => 'nullable',
        ]);

        Tiket::create($data);
        return redirect()->route('tiket.index')->with('success', 'Tiket berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tiket = Tiket::findOrFail($id);
        $events = Event::orderBy('id', 'desc')->get();
        return view('tiket.form_tiket', compact('tiket', 'events'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'tipe_tiket' => 'required|string|max:100',
            'harga'      => 'required|numeric|min:0',
            'kuota'      => 'required|numeric|min:0',
            'benefit'    => 'required',
            'event_id'   => 'nullable',
        ]);

        $tiket = Tiket::findOrFail($id);
        $tiket->update($data);
        return redirect()->route('tiket.index')->with('success', 'Tiket berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tiket = Tiket::findOrFail($id);
        $tiket->delete();
        return redirect()->route('tiket.index')->with('success', 'Tiket berhasil dihapus.');
    }

    private function perluBiodata(): bool
    {
        $user = auth()->user();
        return !$user->isAdmin() && !$user->peserta;
    }

    private function arahkanKeBiodata($id)
    {
        session(['url.intended' => route('tiket.form_beli', $id)]);

        return redirect()->route('peserta.create')
            ->with('error', 'Lengkapi biodata dulu untuk melanjutkan pembelian tiket.');
    }

    public function formBeli($id)
    {
        if ($this->perluBiodata()) {
            return $this->arahkanKeBiodata($id);
        }

        $tiket = Tiket::with('event')->findOrFail($id);
        return view('tiket.beli_tiket', compact('tiket'));
    }

    public function beli(Request $request, $id)
    {
        if ($this->perluBiodata()) {
            return $this->arahkanKeBiodata($id);
        }

        $request->validate([
            'jumlah_beli' => 'required|integer|min:1'
        ]);

        $tiket = Tiket::findOrFail($id);
        $jumlah = $request->jumlah_beli;

        if ($tiket->kuota < $jumlah) {
            return back()->with('error', 'Maaf, sisa kuota tiket tidak mencukupi! Sisa: ' . $tiket->kuota);
        }

        $total_harga = $tiket->harga * $jumlah;

        Transaksi::create([
            'user_id'     => auth()->id(),
            'tiket_id'    => $tiket->id_tiket,
            'jumlah_beli' => $jumlah,
            'total_harga' => $total_harga
        ]);

        $tiket->decrement('kuota', $jumlah);

        return redirect()->route('tiket.saya')->with('success', 'Berhasil membeli ' . $jumlah . ' tiket!');
    }

    public function tiketSaya()
    {
        $transaksis = Transaksi::where('user_id', auth()->id())
            ->with('tiket.event')
            ->get();

        return view('tiket.tiket_saya', compact('transaksis'));
    }

    public function batalkan($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->user_id !== auth()->id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        $tiket = Tiket::findOrFail($transaksi->tiket_id);
        $tiket->increment('kuota', $transaksi->jumlah_beli);
        $transaksi->delete();

        return redirect()->route('tiket.saya')->with('success', 'Tiket berhasil dibatalkan. Kuota telah dikembalikan.');
    }

    public function laporanPenjualan()
    {
        $transaksis = Transaksi::with(['user', 'tiket.event'])->orderBy('created_at', 'desc')->get();
        return view('tiket.laporan_penjualan', compact('transaksis'));
    }

    public function apiIndex()
    {
        $tikets = Tiket::with('event')->orderBy('id_tiket', 'desc')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data tiket berhasil diambil',
            'data'    => $tikets,
        ], 200);
    }

    public function apiShow($id)
    {
        $tiket = Tiket::with('event')->find($id);

        if (!$tiket) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tiket tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail tiket berhasil diambil',
            'data'    => $tiket,
        ], 200);
    }
}
