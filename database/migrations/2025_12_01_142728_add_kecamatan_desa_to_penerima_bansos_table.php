<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('penerima_bansos', function (Blueprint $table) {
            $table->string('kecamatan')->nullable();
            $table->string('desa')->nullable();

            // OPTIONAL: hapus foreign key kalau masih ada
            $table->dropForeign(['kecamatan_id']);
            $table->dropForeign(['desa_id']);

            // hapus column lama
            $table->dropColumn(['kecamatan_id', 'desa_id']);
        });
    }

    public function down()
    {
        Schema::table('penerima_bansos', function (Blueprint $table) {
            $table->foreignId('kecamatan_id')->constrained('kecamatan')->onDelete('cascade');
            $table->foreignId('desa_id')->constrained('desa')->onDelete('cascade');

            $table->dropColumn(['kecamatan', 'desa']);
        });
    }
};
