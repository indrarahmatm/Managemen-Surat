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
        Schema::table('letters', function (Blueprint $table) {
            $table->index(['type', 'tanggal'], 'letters_type_tanggal_index');
            $table->index(['type', 'status'], 'letters_type_status_index');
            $table->index('deleted_at', 'letters_deleted_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('letters', function (Blueprint $table) {
            $table->dropIndex('letters_type_tanggal_index');
            $table->dropIndex('letters_type_status_index');
            $table->dropIndex('letters_deleted_at_index');
        });
    }
};
