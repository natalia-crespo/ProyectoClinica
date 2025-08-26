<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('requisitos', function (Blueprint $table) {
            $table->id('codRequisito');
            $table->string('descripRequisito', 200);
        });
    }
    public function down(): void {
        Schema::dropIfExists('requisitos');
    }
};

