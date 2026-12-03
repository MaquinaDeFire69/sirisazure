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
        Schema::create('personas_morales', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->bigInteger('institucion_id')->unsigned();
            $table->bigInteger('acuse_id')->unsigned();
            $table->string('id_referencia_s3',255);
            $table->date('fecha');
            $table->string('expediente',60);
            $table->tinyInteger('ente_publico_s3')->unsigned();
            $table->string('nombre_razon_social',255);
            $table->string('objeto_social',255)->nullable();
            $table->string('rfc_razon_social',15)->nullable();
            $table->string('nombre_representante',150)->nullable();
            $table->string('primer_apellido_representante',100)->nullable();
            $table->string('segundo_apellido_representante',100)->nullable();
            $table->string('curp_representante',20)->nullable();
            $table->string('rfc_repesentante',15)->nullable();
            $table->string('falta_cometida',255);
            $table->string('nombre_normatividad',255)->nullable();
            $table->string('articulo',255)->nullable();
            $table->string('fraccion',255)->nullable();
            $table->date('fecha_resolucion');
            $table->date('fecha_notificacion')->nullable();
            $table->date('fecha_resolucion_firme')->nullable();
            $table->date('fecha_notificacion_firme')->nullable();
            $table->tinyInteger('inhabilitacion_anios')->unsigned()->nullable();
            $table->tinyInteger('inhabilitacion_meses')->unsigned()->nullable();
            $table->tinyInteger('inhabilitacion_dias')->unsigned()->nullable();
            $table->date('inhabilitacion_inicio')->nullable();
            $table->date('inhabilitacion_final')->nullable();
            $table->tinyInteger('es_inhabilitado')->comment('1=Habilitado, 0=Inhabilitado');
            $table->boolean('estatus')->comment('1=Activo, 0=Inactivo')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas_morales');
    }
};
