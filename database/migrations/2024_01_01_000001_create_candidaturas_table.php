<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidaturas', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_cargo', ['conselho_diretor', 'conselho_fiscal']);
            
            // Dados pessoais
            $table->string('nome');
            $table->string('estado_civil');
            $table->date('data_nascimento');
            $table->string('rg');
            $table->string('cpf');
            $table->string('profissao');
            $table->string('endereco');
            $table->string('quadra');
            $table->string('lote');
            
            // Declarações
            $table->boolean('declara_obrigacoes_financeiras')->default(false);
            $table->boolean('declara_requisitos_estatutarios')->default(false);
            $table->boolean('declara_sem_litigio')->default(false);
            $table->boolean('declara_elegibilidade')->default(false);
            
            // Foto
            $table->string('foto_path')->nullable();
            
            // Data da candidatura
            $table->timestamp('data_candidatura');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidaturas');
    }
};