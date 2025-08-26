<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('servicios', function (Blueprint $table) {
            $table->id('codServ');
            $table->date('fechaSol')->nullable();
            $table->time('horaSol')->nullable();
            $table->string('nroServ', 50)->unique()->nullable();
            $table->date('fechaAten')->nullable();
            $table->time('horaAten')->nullable();
            $table->date('fechaEnt')->nullable();
            $table->time('horaEnt')->nullable();
            $table->enum('tipoSeg', ['AsegEmergencia','AsegRegular','NoAsegEmergencia','NoAsegRegular'])->nullable();
            $table->string('nroFicha', 50)->nullable();
            $table->enum('estado', ['Programado','Atendido','Entregado','EnProceso'])->nullable();

            $table->unsignedBigInteger('codPa')->nullable();
            $table->unsignedBigInteger('codMed')->nullable();
            $table->unsignedBigInteger('codTest')->nullable();
            $table->date('fechaCrono')->nullable();

            $table->foreign('codPa')->references('codPa')->on('pacientes')->nullOnDelete();
            $table->foreign('codMed')->references('codMed')->on('medicos')->nullOnDelete();
            $table->foreign('codTest')->references('codTest')->on('tipo_estudios')->nullOnDelete();
            $table->foreign('fechaCrono')->references('fechaCrono')->on('cronograma_atenciones')->nullOnDelete();
        });
    }
    public function down(): void {
        Schema::dropIfExists('servicios');
    }
};
