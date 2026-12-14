<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('services', 'harga_barang')) {
            Schema::table('services', function (Blueprint $table) {
                $table->decimal('harga_barang', 12, 2)->default(0);
            });
        }

        if (!Schema::hasColumn('services', 'biaya_jasa')) {
            Schema::table('services', function (Blueprint $table) {
                $table->decimal('biaya_jasa', 12, 2)->default(0);
            });
        }
    }

    public function down(): void
    {
        $columns = [];

        if (Schema::hasColumn('services', 'harga_barang')) {
            $columns[] = 'harga_barang';
        }

        if (Schema::hasColumn('services', 'biaya_jasa')) {
            $columns[] = 'biaya_jasa';
        }

        if (!empty($columns)) {
            Schema::table('services', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};