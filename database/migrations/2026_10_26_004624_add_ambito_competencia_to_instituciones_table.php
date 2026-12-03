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
    Schema::table('instituciones', function (Blueprint $table) {
        $table->boolean('ambito_competencia')
            ->default(false)
            ->comment('1=Si aplica la resolución de faltas graves y faltas no graves, 0=Solo aplica la resolución de faltas no graves (OIC)');
    });
}

public function down(): void
{
    Schema::table('instituciones', function (Blueprint $table) {
        $table->dropColumn('ambito_competencia');
    });
}
};
