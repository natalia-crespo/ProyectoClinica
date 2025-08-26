<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('diagnosticos', function (Blueprint $table) {
            $table->id('codDiag');
            $table->string('descripDiag', 200);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('diagnosticos');
    }
};
