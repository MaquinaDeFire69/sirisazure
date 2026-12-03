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
        Schema::create('acuses', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->bigInteger('institucion_id')->unsigned();
            $table->bigInteger('periodo_id')->unsigned();
            $table->string('descripcion',255);
            $table->string('validacion_acuse',255);
            $table->smallInteger('total_sp_no_graves')->unsigned();
            $table->smallInteger('total_sp_graves')->unsigned();
            $table->smallInteger('total_pf_graves')->unsigned();
            $table->smallInteger('total_pm_graves')->unsigned();
            $table->smallInteger('total_registros')->unsigned();
            $table->date('fecha_registro_s3');
            $table->date('fecha_reporte_acuse');
            $table->tinyInteger('estado_reporte_acuse')->comment('1=Normal, 2=Extemporaneo');
            $table->tinyInteger('tipo_acuse')->comment('1=Faltas graves, 2=Faltas no graves');            
            $table->boolean('estatus')->comment('1=Activo, 0=Inactivo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acuses');
    }
};
