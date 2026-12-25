<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PesertaResource;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaApiController extends Controller
{
    private function rules(bool $partial = false): array
    {
        $rules = [
            'nama'      => 'required|string|max:100',
            'nim'       => 'required|string|max:20',
            'instansi'  => 'required|string|max:100',
            'no_kontak' => 'required|string|max:20',
            'email'     => 'required|email|max:100',
            'user_id'   => 'nullable|exists:users,id',
        ];

        // PATCH: hanya field yang dikirim yang divalidasi
        return $partial
            ? array_map(fn ($rule) => 'sometimes|' . $rule, $rules)
            : $rules;
    }

    // GET /api/peserta?q=kata
    public function index(Request $request)
    {
        $query = Peserta::query();

        if ($q = $request->query('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                  ->orWhere('nim', 'like', "%{$q}%")
                  ->orWhere('instansi', 'like', "%{$q}%");
            });
        }

        return PesertaResource::collection($query->orderBy('id')->paginate(10));
    }

    // GET /api/peserta/{id}
    public function show($id)
    {
        return new PesertaResource(Peserta::findOrFail($id));
    }

    // POST /api/peserta
    public function store(Request $request)
    {
        $peserta = Peserta::create($request->validate($this->rules()));

        return response()->json([
            'message' => 'Data peserta berhasil ditambahkan',
            'data'    => new PesertaResource($peserta),
        ], 201);
    }

    // PUT/PATCH /api/peserta/{id}
    public function update(Request $request, $id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->update($request->validate($this->rules($request->isMethod('patch'))));

        return response()->json([
            'message' => 'Data peserta berhasil diperbarui',
            'data'    => new PesertaResource($peserta),
        ]);
    }

    // DELETE /api/peserta/{id}
    public function destroy($id)
    {
        Peserta::findOrFail($id)->delete();

        return response()->json(['message' => 'Data peserta berhasil dihapus']);
    }
}