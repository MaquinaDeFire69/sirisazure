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
        Schema::create('instituciones', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('nombre',255);
            $table->tinyInteger('ente_publico_s3')->unsigned();
            $table->boolean('ambito_competencia')->comment('1=Si aplica la resolución de faltas graves y faltas no graves, 0=Solo aplica la resolución de faltas no graves (OIC)');            
            $table->boolean('estatus')->comment('1=Activo, 0=Inactivo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instituciones');
    }
};
