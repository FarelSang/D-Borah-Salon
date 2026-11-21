<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetailBusana extends Model
{
    protected $table = 'detail_busana';

    protected $primaryKey = 'id_detail_busana';

    protected $fillable = [
        'id_busana',
        'ukuran',
        'stok',
    ];

    public function busana(): BelongsTo
    {
        return $this->belongsTo(Busana::class, 'id_busana', 'id_busana');
    }

    public function detailReservasi(): HasMany
    {
        return $this->hasMany(DetailReservasi::class, 'id_detail_busana', 'id_detail_busana');
    }
}