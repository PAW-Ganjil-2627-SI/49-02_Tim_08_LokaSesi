<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    use HasFactory;

    protected $table = 'tikets';
    protected $primaryKey = 'id_tiket';
    protected $fillable = ['tipe_tiket', 'harga', 'kuota', 'benefit', 'event_id'];

    public function event()
    {
        return $this->belongsTo(\App\Models\Event::class, 'event_id');
    }

}
