<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Criar usuário administrador padrão
        User::create([
            'name' => 'Administrador',
            'email' => 'tecnologia@associacaoalphaville.com.br',
            'password' => Hash::make('Ray@1485'),
        ]);

        // Você pode adicionar mais usuários aqui se necessário
    }
}