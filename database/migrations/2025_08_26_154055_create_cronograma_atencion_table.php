<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cronograma_atenciones', function (Blueprint $table) {
            $table->date('fechaCrono')->primary();
            $table->integer('cantDispo')->nullable();
            $table->integer('cantFijo')->nullable();
            $table->enum('estado', ['activo','inactivoPas','inactivoFut'])->nullable();
            $table->unsignedBigInteger('codPerSupervisor')->nullable();

            $table->foreign('codPerSupervisor')->references('codPer')->on('supervisores')->cascadeOnDelete();
        });
    }
    public function down(): void {
        Schema::dropIfExists('cronograma_atenciones');
    }
};
