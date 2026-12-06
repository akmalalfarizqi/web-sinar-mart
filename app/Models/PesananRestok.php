<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananRestok extends Model
{
    protected $table = 'pesanan_restok';
    public $timestamps = false;
    protected $fillable = [
        'no_po', 'pemasok_id', 'kode_barang',
        'jumlah_pesanan', 'tanggal', 'status', 'dibuat_oleh', 'catatan'
    ];

    public function pemasok() { return $this->belongsTo(Pemasok::class, 'pemasok_id'); }
    public function barang() { return $this->belongsTo(Barang::class, 'kode_barang', 'kode'); }
    public function pembuat() { return $this->belongsTo(Pengguna::class, 'dibuat_oleh'); }
}