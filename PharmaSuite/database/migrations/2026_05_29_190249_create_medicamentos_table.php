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
        Schema::table('medicamentos', function (Blueprint $table) {
            $table->string('codigo', 50)->unique()->after('id');
            $table->string('fabricante', 100)->nullable()->after('nome');
            $table->decimal('preco', 10, 2)->default(0.00)->after('fabricante');
            $table->integer('quantidade')->default(0)->after('preco');
        });
    }

    public function down(): void
    {
        Schema::table('medicamentos', function (Blueprint $table) {
            $table->dropColumn(['codigo', 'fabricante', 'preco', 'quantidade']);
        });
    }
};