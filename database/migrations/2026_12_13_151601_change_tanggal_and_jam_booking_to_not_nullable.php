<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->date('tanggal_booking')->nullable(false)->change();
            $table->string('jam_booking')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->date('tanggal_booking')->nullable()->change();
            $table->string('jam_booking')->nullable()->change();
        });
    }
};