<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Busana extends Model
{
    protected $table = 'busana';

    protected $primaryKey = 'id_busana';

    protected $fillable = [
        'id_kategori',
        'nama_busana',
        'deskripsi',
        'harga_sewa',
        'foto',
        'status',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailBusana(): HasMany
    {
        return $this->hasMany(DetailBusana::class, 'id_busana', 'id_busana');
    }
}