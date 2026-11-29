<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'nama_servis',
        'deskripsi',
        'gambar',          // path foto di storage/app/public, contoh: layanan/abc.jpg
        'harga',
        'estimasi_waktu',
        'harga_barang',
        'biaya_jasa',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'service_id');
    }
}