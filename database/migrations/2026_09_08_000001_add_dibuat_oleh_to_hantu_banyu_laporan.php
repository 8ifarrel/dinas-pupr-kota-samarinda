<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Catat admin yang membuat laporan Hantu Banyu, untuk keperluan telusur.
 */
return new class extends Migration {
  public function up(): void
  {
    Schema::table('hantu_banyu_laporan', function (Blueprint $table) {
      // Dibiarkan kosong untuk laporan kiriman API, dan tidak ikut terhapus
      // kalau akun adminnya dihapus (laporannya tetap sah).
      $table->unsignedBigInteger('dibuat_oleh_user_id')
        ->nullable()
        ->after('pelapor_id');
      $table->foreign('dibuat_oleh_user_id')->references('id')->on('users')->nullOnDelete();
    });
  }

  public function down(): void
  {
    Schema::table('hantu_banyu_laporan', function (Blueprint $table) {
      $table->dropForeign(['dibuat_oleh_user_id']);
      $table->dropColumn('dibuat_oleh_user_id');
    });
  }
};
