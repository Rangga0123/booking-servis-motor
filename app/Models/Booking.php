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
        'nama_pelanggan',
        'no_hp',
        'nama_motor',
        'jenis_servis',
        'tanggal_booking',
        'jam_booking',
        'keluhan',
        'status',
        'harga',
        'harga_barang',
        'biaya_jasa',
        'alasan_penolakan',
        'email_pelanggan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}