<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Speaker;
use Illuminate\Http\Request;

class SpeakerController extends Controller
{
    public function index()
    {
        // User & tamu: speaker dilihat lewat detail event
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect()->route('events.index');
        }

        $speakers = Speaker::with('event')->latest()->get();
        return view('speakers.index', compact('speakers'));
    }

    public function create()
    {
        $events = Event::orderBy('id', 'desc')->get();
        return view('speakers.create', compact('events'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id'   => 'nullable|exists:pengelolaan_event,id',
            'nama'       => 'required|string|max:100',
            'keahlian'   => 'required|string|max:100',
            'institusi'  => 'required|string|max:150',
            'portofolio' => 'nullable|url|max:255',
        ]);

        Speaker::create($data);

        return redirect()->route('speakers.index')->with('success', 'Data pembicara berhasil ditambahkan.');
    }

    public function edit(Speaker $speaker)
    {
        $events = Event::orderBy('id', 'desc')->get();
        return view('speakers.edit', compact('speaker', 'events'));
    }

    public function update(Request $request, Speaker $speaker)
    {
        $data = $request->validate([
            'event_id'   => 'nullable|exists:pengelolaan_event,id',
            'nama'       => 'required|string|max:100',
            'keahlian'   => 'required|string|max:100',
            'institusi'  => 'required|string|max:150',
            'portofolio' => 'nullable|url|max:255',
        ]);

        $speaker->update($data);

        return redirect()->route('speakers.index')->with('success', 'Data pembicara berhasil diperbarui.');
    }

    public function destroy(Speaker $speaker)
    {
        $speaker->delete();

        return redirect()->route('speakers.index')->with('success', 'Data pembicara berhasil dihapus.');
    }
}