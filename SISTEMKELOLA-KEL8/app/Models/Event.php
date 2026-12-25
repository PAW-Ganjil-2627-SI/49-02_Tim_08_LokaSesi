<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'pengelolaan_event';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'judul_event',
        'deskripsi',
        'kategori',
        'silabus',
        'durasi_sesi',
        'tanggal_mulai',
        'tanggal_selesai',
        'waktu_mulai',
        'tempat',
        'alamat',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function pendaftarans() { return $this->hasMany(\App\Models\Pendaftaran::class); }
    public function tikets()       { return $this->hasMany(\App\Models\Tiket::class); }
    public function speakers()     { return $this->hasMany(\App\Models\Speaker::class, 'event_id', 'id'); }

    public function getRentangTanggalAttribute(): string
    {
        if (!$this->tanggal_mulai) return '-';

        $mulai = $this->tanggal_mulai->copy()->locale('id')->translatedFormat('d F Y');

        if (!$this->tanggal_selesai || $this->tanggal_selesai->isSameDay($this->tanggal_mulai)) {
            return $mulai;
        }

        return $mulai . ' - ' . $this->tanggal_selesai->copy()->locale('id')->translatedFormat('d F Y');
    }

    public function getWaktuLabelAttribute(): string
    {
        if (!$this->waktu_mulai) return '-';

        return Carbon::parse($this->waktu_mulai)->format('H.i') . ' WIB';
    }
}