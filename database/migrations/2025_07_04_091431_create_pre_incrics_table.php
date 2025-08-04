<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('pre_incrics', function (Blueprint $table) {
            $table->id();
            
            // Tipo de documento
            $table->enum('tipo_documento', ['bi', 'cedula', 'nenhum'])->default('nenhum');
            $table->string('numero_documento')->nullable();
            $table->string('documento_cedula_path')->nullable();
            
            // Dados do aluno
            $table->string('nome_completo');
            $table->string('nome_mae')->nullable();
            $table->string('nome_pai')->nullable();
            $table->date('data_nascimento')->nullable();
            
            // Dados complementares
            $table->string('encarregado_educacao');
            $table->string('telefone_principal');
            $table->string('telefone_alternativo');
            $table->text('endereco_completo');
            
            // Informações acadêmicas
            $table->foreignId('nivel_id')->constrained('levels');
            $table->foreignId('classe_id')->nullable()->constrained('classes');
            $table->foreignId('curso_id')->nullable()->constrained();
            $table->string('turno');
            
            // Documentação
            $table->string('certificado_anterior_path')->nullable();
            
            // Status e controle
            $table->enum('status', ['pendente', 'validada', 'matriculada', 'rejeitada'])->default('pendente');
            $table->text('observacoes')->nullable();
            $table->string('origem')->default('site');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('pre_inscricoes');
    }
};