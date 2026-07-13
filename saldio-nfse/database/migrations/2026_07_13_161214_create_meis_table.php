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
        Schema::create('meis', function (Blueprint $table) {
            $table->id();
            $table->string('cnpj')->unique();
            $table->string('razao_social');
            $table->string('nome_fantasia')->nullable();
            $table->string('email');
            $table->string('telefone')->nullable();
            $table->string('endereco')->nullable();
            $table->string('municipio');
            $table->string('codigo_municipio');
            $table->string('uf', 2);
            $table->decimal('limite_faturamento', 15, 2)->default(81000.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meis');
    }
};
