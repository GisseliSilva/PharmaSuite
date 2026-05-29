<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laboratorios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produto_id')->constrained('medicamentos')->cascadeOnDelete();
            $table->json('periculosidade')->nullable();
            $table->decimal('temperatura_conservacao', 5, 1)->nullable();
            $table->decimal('volume_restante', 8, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laboratorios');
    }
};