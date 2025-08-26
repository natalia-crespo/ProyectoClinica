<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('personal_imagen', function (Blueprint $table) {
            $table->unsignedBigInteger('codPer')->primary();
            $table->date('fechaInicio')->nullable();
            $table->date('fechaFin')->nullable();

            $table->foreign('codPer')->references('codPer')->on('personal_salud')->cascadeOnDelete();
        });
    }
    public function down(): void {
        Schema::dropIfExists('personal_imagen');
    }
};
