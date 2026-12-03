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
        Schema::create('modulos', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('nombre',25);
            $table->string('icono',100);
            $table->string('vinculo',255)->nullable();
            $table->string('permiso',255)->nullable();
            $table->tinyInteger('orden');
            $table->tinyInteger('tipo')->comment('1=Con opciones, 2=Sin opciones, 3=Título en menú');
            $table->tinyInteger('ambito')->comment('1=Todos, 2=Enlace, 3=Administrador');
            $table->boolean('estatus')->comment('1=Activo, 0=Inactivo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modulos');
    }
};
