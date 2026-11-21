<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $primaryKey = 'id_layanan';

    protected $fillable = [
        'id_kategori',
        'nama_layanan',
        'deskripsi',
        'harga',
        'foto',
        'status',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailReservasi(): HasMany
    {
        return $this->hasMany(DetailReservasi::class, 'id_layanan', 'id_layanan');
    }

    public function ketersediaan(): HasMany
    {
        return $this->hasMany(LayananKetersediaan::class, 'id_layanan', 'id_layanan');
    }

    public function blokirJadwal(): HasMany
    {
        return $this->hasMany(BlokirJadwal::class, 'id_layanan', 'id_layanan');
    }
}