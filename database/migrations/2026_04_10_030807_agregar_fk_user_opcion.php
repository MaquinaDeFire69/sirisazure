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
        Schema::table('user_opcion', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('no action');
                $table->foreign('opcion_id')->references('id')->on('opciones')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $table->dropForeign(['user_id']);
        $table->dropForeign(['opcion_id']);
    }
};
