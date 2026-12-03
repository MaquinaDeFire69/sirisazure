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
        Schema::create('periodos', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->string('descripcion');
            $table->tinyInteger('ejercicio')->unsigned();
            $table->tinyInteger('mes')->unsigned();
            $table->tinyInteger('quincena')->unsigned()->comment('1=Primera, 2=Segunda');
            $table->date('fecha_inicial');
            $table->date('fecha_final');
            $table->date('fecha_reporte_inicial');
            $table->date('fecha_reporte_final');
            $table->boolean('estatus')->comment('1=Activo, 0=Inactivo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periodos');
    }
};
