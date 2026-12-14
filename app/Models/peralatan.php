<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class peralatan extends Model
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori',
        'stok',
        "kondisi",
    ];

    public function transaksiPeminjaman()
    {
        return $this->hasMany(TransaksiPeminjaman::class, 'peralatan_id', 'id');
    }
}
