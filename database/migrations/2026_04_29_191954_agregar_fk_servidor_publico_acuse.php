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
        Schema::table('servidores_publicos', function (Blueprint $table) {
                $table->foreign('acuse_id')->references('id')->on('acuses')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('servidores_publicos', function (Blueprint $table) {
                $table->dropForeign(['acuse_id']);
        });
    }
};
