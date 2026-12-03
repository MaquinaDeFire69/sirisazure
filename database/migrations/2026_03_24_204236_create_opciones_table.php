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
        Schema::create('opciones', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->integer('modulo_id')->unsigned();
            $table->string('nombre',50);
            $table->string('vinculo',255);
            $table->string('permiso',255);
            $table->tinyInteger('orden');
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
        Schema::dropIfExists('opciones');
    }
};
