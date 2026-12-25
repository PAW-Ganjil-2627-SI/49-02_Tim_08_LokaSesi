<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('id', 'desc')->get();

        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    private function rules(): array
    {
        return [
            'judul_event'     => 'required|string|max:100',
            'deskripsi'       => 'required|string|max:180',
            'kategori'        => ['required', Rule::in(['Teknologi', 'Bisnis'])],
            'silabus'         => 'required|string',
            'durasi_sesi'     => 'required|integer|min:1',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu_mulai'     => 'required|date_format:H:i',
            'tempat'          => 'required|string|max:100',
            'alamat'          => 'required|string|max:200',
        ];
    }

    public function store(Request $request)
    {
        $event = Event::create($request->validate($this->rules()));

        $defaultTikets = [
            [
                'tipe_tiket' => 'Early Bird',
                'harga'      => 50000,
                'kuota'      => 50,
                'benefit'    => 'Sertifikat, akses materi',
                'event_id'   => $event->id,
            ],
            [
                'tipe_tiket' => 'Regular',
                'harga'      => 75000,
                'kuota'      => 100,
                'benefit'    => 'Sertifikat, snack, akses materi',
                'event_id'   => $event->id,
            ],
            [
                'tipe_tiket' => 'VIP',
                'harga'      => 150000,
                'kuota'      => 30,
                'benefit'    => 'Sertifikat, snack, makan siang, akses materi & VIP seat',
                'event_id'   => $event->id,
            ],
        ];

        foreach ($defaultTikets as $dataTiket) {
            Tiket::create($dataTiket);
        }

        return redirect()->route('events.index')->with('success', 'Event dan paket tiket berhasil ditambahkan!');
    }

    public function show(Event $event)
    {
        $event->load(['tikets', 'speakers']);

        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $event->update($request->validate($this->rules()));

        return redirect()->route('events.index')->with('success', 'Event berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus!');
    }
}