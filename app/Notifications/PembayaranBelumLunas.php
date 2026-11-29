<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PembayaranBelumLunas extends Notification
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'judul'      => 'Pembayaran Belum Lunas',
            'pesan'      => 'Servis motor kamu sudah selesai. Silakan lakukan pembayaran di Bengkel Royal Motor. Jika sudah membayar, mohon abaikan pesan ini.',
            'total'      => $this->booking->harga,
            'url'        => route('booking.show', $this->booking->id),
        ];
    }
}