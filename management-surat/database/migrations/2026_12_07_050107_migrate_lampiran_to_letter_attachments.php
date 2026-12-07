<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('letters')
            ->whereNotNull('lampiran_path')
            ->orderBy('id')
            ->get()
            ->each(function (object $letter): void {
                DB::table('letter_attachments')->insert([
                    'letter_id' => $letter->id,
                    'path' => $letter->lampiran_path,
                    'nama' => $letter->lampiran_nama ?: basename($letter->lampiran_path),
                    'ukuran' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        Schema::table('letters', function (Blueprint $table) {
            $table->dropColumn(['lampiran_path', 'lampiran_nama']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('letters', function (Blueprint $table) {
            $table->string('lampiran_path')->nullable()->after('keterangan');
            $table->string('lampiran_nama')->nullable()->after('lampiran_path');
        });

        DB::table('letters')
            ->orderBy('id')
            ->get()
            ->each(function (object $letter): void {
                $attachment = DB::table('letter_attachments')
                    ->where('letter_id', $letter->id)
                    ->orderBy('id')
                    ->first();

                if ($attachment) {
                    DB::table('letters')->where('id', $letter->id)->update([
                        'lampiran_path' => $attachment->path,
                        'lampiran_nama' => $attachment->nama,
                    ]);
                }
            });

        Schema::dropIfExists('letter_attachments');
    }
};
