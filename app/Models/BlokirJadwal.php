<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlokirJadwal extends Model
{
    protected $table = 'blokir_jadwal';

    protected $primaryKey = 'id_blokir';

    protected $fillable = [
        'id_layanan',
        'tanggal_mulai',
        'tanggal_selesai',
        'alasan',
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'id_layanan', 'id_layanan');
    }
}