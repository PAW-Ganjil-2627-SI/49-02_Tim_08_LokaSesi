<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'nama'       => $this->nama,
            'nim'        => $this->nim,
            'instansi'   => $this->instansi,
            'no_kontak'  => $this->no_kontak,
            'email'      => $this->email,
            'user_id'    => $this->user_id,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}