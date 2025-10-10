<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        // Se já estiver autenticado, redireciona para admin
        if (Auth::check()) {
            return redirect()->route('admin.candidaturas.index');
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Digite um e-mail válido.',
            'password.required' => 'O campo senha é obrigatório.',
        ]);

        try {
            // Tentar autenticar
            if (Auth::attempt($credentials, $request->filled('remember'))) {
                $request->session()->regenerate();
                
                // Log de sucesso
                Log::info('Login realizado com sucesso', ['email' => $credentials['email']]);
                
                // Redirecionar para área administrativa
                return redirect()->intended(route('admin.candidaturas.index'))
                    ->with('success', 'Login realizado com sucesso!');
            }

            // Se falhou, registrar tentativa
            Log::warning('Tentativa de login falhou', ['email' => $credentials['email']]);
            
            return back()
                ->withErrors(['email' => 'As credenciais fornecidas não correspondem aos nossos registros.'])
                ->onlyInput('email');
                
        } catch (\Exception $e) {
            Log::error('Erro no login', [
                'error' => $e->getMessage(),
                'email' => $credentials['email']
            ]);
            
            return back()
                ->withErrors(['email' => 'Ocorreu um erro ao tentar fazer login. Tente novamente.'])
                ->onlyInput('email');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')
            ->with('success', 'Logout realizado com sucesso!');
    }
}