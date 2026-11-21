<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailReservasi extends Model
{
    protected $table = 'detail_reservasi';

    protected $primaryKey = 'id_detail_reservasi';

    protected $fillable = [
        'id_reservasi',
        'id_layanan',
        'id_detail_busana',
        'jumlah',
        'harga',
        'subtotal',
        'catatan',
    ];

    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'id_layanan', 'id_layanan');
    }

    public function detailBusana(): BelongsTo
    {
        return $this->belongsTo(DetailBusana::class, 'id_detail_busana', 'id_detail_busana');
    }
}