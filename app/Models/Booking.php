<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'service_id',
        'mechanic_id',
        'nama_pelanggan',
        'no_hp',
        'nama_motor',
        'jenis_servis',
        'tanggal_booking',
        'jam_booking',
        'keluhan',
        'metode_pembayaran',
        'status',
        'harga',
        'harga_barang',
        'biaya_jasa',
        'payment_status',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    // Booking dimiliki oleh satu pelanggan.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Booking terhubung dengan satu layanan.
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    // Booking bisa ditangani oleh satu mekanik.
    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class, 'mechanic_id');
    }

    // Cek apakah pesanan sudah dibayar.
    public function isLunas(): bool
    {
        return $this->payment_status === 'lunas';
    }
}