<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('personal_salud', function (Blueprint $table) {
            $table->id('codPer');
            $table->string('usuarioPer', 50)->unique();
            $table->string('clavePer', 100);
            $table->string('nomPer', 100)->nullable();
            $table->string('paternoPer', 100)->nullable();
            $table->string('maternoPer', 100)->nullable();
            $table->enum('tipoPer', ['imagen','supervisor']);
            $table->string('estado', 20)->nullable();
        });
    }
    public function down(): void {
        Schema::dropIfExists('personal_salud');
    }
};
