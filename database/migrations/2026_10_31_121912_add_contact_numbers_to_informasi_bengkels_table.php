<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('informasi_bengkels', function (Blueprint $table) {
            $table->string('wa_pemilik', 20)->nullable();
            $table->string('wa_admin_website', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('informasi_bengkels', function (Blueprint $table) {
            $table->dropColumn([
                'wa_pemilik',
                'wa_admin_website',
            ]);
        });
    }
};