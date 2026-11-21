<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LayananKetersediaan extends Model
{
    protected $table = 'layanan_ketersediaan';

    protected $primaryKey = 'id_ketersediaan';

    protected $fillable = [
        'id_layanan',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'status',
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'id_layanan', 'id_layanan');
    }
}