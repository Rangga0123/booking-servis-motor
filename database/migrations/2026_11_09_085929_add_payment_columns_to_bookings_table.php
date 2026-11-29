<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('bookings', 'payment_status')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('payment_status')->default('belum_lunas')->after('status');
                $table->timestamp('paid_at')->nullable()->after('payment_status');
            });
        }

        // Pesanan lama yang sudah Selesai dianggap Lunas, supaya laporan lama tidak berubah.
        DB::table('bookings')
            ->whereRaw('LOWER(status) = ?', ['selesai'])
            ->update([
                'payment_status' => 'lunas',
                'paid_at' => DB::raw('updated_at'),
            ]);
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'paid_at']);
        });
    }
};