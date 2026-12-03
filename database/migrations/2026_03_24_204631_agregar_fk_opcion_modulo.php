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
        Schema::table('opciones', function (Blueprint $table) {
            $table->foreign('modulo_id')->references('id')->on('modulos')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('opciones', function (Blueprint $table) {
            $table->dropForeign(['modulo_id']);
        });
    }
};
