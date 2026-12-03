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
        Schema::table('sanciones_servidores', function (Blueprint $table) {
                $table->foreign('servidor_publico_id')->references('id')->on('servidores_publicos')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sanciones_servidores', function (Blueprint $table) {
                $table->dropForeign(['servidor_publico_id']);
        });
    }
};
