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
        Schema::table('acuses', function (Blueprint $table) {
                $table->foreign('periodo_id')->references('id')->on('periodos')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('acuses', function (Blueprint $table) {
                $table->dropForeign(['periodo_id']);
        });
    }
};
