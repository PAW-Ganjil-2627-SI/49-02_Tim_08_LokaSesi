<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SpeakerInstitution;
use Illuminate\Http\Request;

class SpeakerApiController extends Controller
{
    // GET /api/speaker-institutions
    public function index()
    {
        $items = SpeakerInstitution::with('speaker')->latest()->get();

        return response()->json([
            'message' => 'Daftar institusi pembicara',
            'data' => $items,
        ]);
    }

    // POST /api/speaker-institutions
    public function store(Request $request)
    {
        $data = $request->validate([
            'speaker_id' => ['required', 'exists:speakers,id'],
            'nama_institusi' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'tahun_mulai' => ['required', 'integer', 'min:1900', 'max:2100'],
            'tahun_selesai' => ['nullable', 'integer', 'min:1900', 'max:2100', 'gte:tahun_mulai'],
        ]);

        $item = SpeakerInstitution::create($data);

        return response()->json([
            'message' => 'Data berhasil disimpan',
            'data' => $item,
        ], 201);
    }

    // GET /api/speaker-institutions/{speakerInstitution}
    public function show(SpeakerInstitution $speakerInstitution)
    {
        $speakerInstitution->load('speaker');

        return response()->json([
            'message' => 'Detail institusi pembicara',
            'data' => $speakerInstitution,
        ]);
    }

    // PUT/PATCH /api/speaker-institutions/{speakerInstitution}
    public function update(Request $request, SpeakerInstitution $speakerInstitution)
    {
        $data = $request->validate([
            'speaker_id' => ['sometimes', 'required', 'exists:speakers,id'],
            'nama_institusi' => ['sometimes', 'required', 'string', 'max:255'],
            'jabatan' => ['sometimes', 'required', 'string', 'max:255'],
            'tahun_mulai' => ['sometimes', 'required', 'integer', 'min:1900', 'max:2100'],
            'tahun_selesai' => ['nullable', 'integer', 'min:1900', 'max:2100', 'gte:tahun_mulai'],
        ]);

        $speakerInstitution->update($data);

        return response()->json([
            'message' => 'Data berhasil diperbarui',
            'data' => $speakerInstitution,
        ]);
    }

    // DELETE /api/speaker-institutions/{speakerInstitution}
    public function destroy(SpeakerInstitution $speakerInstitution)
    {
        $speakerInstitution->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus',
        ]);
    }
}
