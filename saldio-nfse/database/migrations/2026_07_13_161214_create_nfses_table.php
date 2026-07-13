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
        Schema::create('nfses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mei_id')->constrained('meis')->onDelete('cascade');
            $table->integer('numero')->nullable();
            $table->string('codigo_verificacao')->nullable();
            $table->string('status')->default('rascunho'); // rascunho, emitida, cancelada
            $table->dateTime('data_emissao')->nullable();
            $table->decimal('valor_servico', 15, 2);
            $table->string('codigo_servico');
            $table->text('descricao_servico');
            $table->string('tomador_cnpj_cpf');
            $table->string('tomador_razao_social');
            $table->string('tomador_email')->nullable();
            $table->string('tomador_telefone')->nullable();
            $table->json('dps_payload')->nullable();
            $table->json('retorno_payload')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nfses');
    }
};
