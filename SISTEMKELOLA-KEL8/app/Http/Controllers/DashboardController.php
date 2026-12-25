<?php

namespace App\Http\Controllers;

use App\Models\{Event, Speaker, Tiket, Peserta, Transaksi};

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return view('dashboard.admin', [
                'totalEvent'       => Event::count(),
                'totalSpeaker'     => Speaker::count(),
                'totalTiket'       => Tiket::count(),
                'totalPeserta'     => Peserta::count(),
                'daftarTiket'      => Tiket::all(),
                'terjual'          => Transaksi::selectRaw('tiket_id, SUM(jumlah_beli) as total')
                                        ->groupBy('tiket_id')
                                        ->pluck('total', 'tiket_id'),
                'transaksiTerbaru' => Transaksi::with(['user', 'tiket'])->latest('id')->take(5)->get(),
            ]);
        }

        return view('dashboard.user', [
            'totalEvent'   => Event::count(),
            'totalTiket'   => Tiket::count(),
            'eventTerbaru' => Event::latest('id')->take(3)->get(),
        ]);
    }
}