<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tipoestudio_requisito', function (Blueprint $table) {
            $table->unsignedBigInteger('codTest');
            $table->unsignedBigInteger('codRequisito');
            $table->string('observacion', 200)->nullable();

            $table->primary(['codTest','codRequisito']);
            $table->foreign('codTest')->references('codTest')->on('tipo_estudios')->cascadeOnDelete();
            $table->foreign('codRequisito')->references('codRequisito')->on('requisitos')->cascadeOnDelete();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tipoestudio_requisito');
    }
};

