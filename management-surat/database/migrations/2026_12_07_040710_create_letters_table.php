<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('letters', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->index();
            $table->string('nomor_surat')->index();
            $table->date('tanggal');
            $table->string('perihal');
            $table->string('tujuan')->nullable();
            $table->string('pengirim')->nullable();
            $table->string('alamat')->nullable();
            $table->string('status', 20)->default('baru');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};
