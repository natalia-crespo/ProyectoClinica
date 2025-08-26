<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('asignacion_consultorios', function (Blueprint $table) {
            $table->id('idAsignacion');
            $table->date('fechaInicio')->nullable();
            $table->date('fechaFin')->nullable();

            $table->unsignedBigInteger('codPerImagen')->nullable();
            $table->unsignedBigInteger('codCons')->nullable();
            $table->unsignedBigInteger('codServ')->nullable();
            $table->unsignedBigInteger('codSupervisor')->nullable();

            $table->foreign('codPerImagen')->references('codPer')->on('personal_imagen')->nullOnDelete();
            $table->foreign('codCons')->references('codCons')->on('consultorios')->nullOnDelete();
            $table->foreign('codServ')->references('codServ')->on('servicios')->nullOnDelete();
            $table->foreign('codSupervisor')->references('codPer')->on('supervisores')->nullOnDelete();
        });
    }
    public function down(): void {
        Schema::dropIfExists('asignacion_consultorios');
    }
};

