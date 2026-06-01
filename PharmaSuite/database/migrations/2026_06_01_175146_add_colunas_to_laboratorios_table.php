<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        public function up(): void
    {
        Schema::table('laboratorios', function (Blueprint $table) {
            // produto_id já existe, removida daqui
            $table->string('periculosidade')->nullable()->after('produto_id');
            $table->decimal('temperatura_conservacao', 5, 2)->nullable()->after('periculosidade');
            $table->decimal('volume_restante', 10, 2)->nullable()->after('temperatura_conservacao');
        });
    }

    public function down(): void
    {
        Schema::table('laboratorios', function (Blueprint $table) {
            $table->dropColumn(['periculosidade', 'temperatura_conservacao', 'volume_restante']);
        });
    }
};