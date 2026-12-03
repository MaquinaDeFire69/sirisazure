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
        Schema::table('sanciones_fisicas', function (Blueprint $table) {
                $table->foreign('persona_fisica_id')->references('id')->on('personas_fisicas')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sanciones_fisicas', function (Blueprint $table) {
                $table->dropForeign(['persona_fisica_id']);
        });
    }
};
