<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'jenis',
    ];

    public function layanan(): HasMany
    {
        return $this->hasMany(Layanan::class, 'id_kategori', 'id_kategori');
    }

    public function busana(): HasMany
    {
        return $this->hasMany(Busana::class, 'id_kategori', 'id_kategori');
    }
}