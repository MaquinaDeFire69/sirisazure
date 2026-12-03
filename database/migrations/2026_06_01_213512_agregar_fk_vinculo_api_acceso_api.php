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
        Schema::table('vinculos_apis', function (Blueprint $table) {
                $table->foreign('acceso_api_id')->references('id')->on('accesos_apis')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vinculos_apis', function (Blueprint $table) {
                $table->dropForeign(['acceso_api_id']);
        });
    }
};
