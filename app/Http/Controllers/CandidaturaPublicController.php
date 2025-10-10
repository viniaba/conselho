<?php

namespace App\Http\Controllers;

use App\Http\Requests\CandidaturaRequest;
use App\Services\CandidaturaService;
use Illuminate\Http\Request;

class CandidaturaPublicController extends Controller
{
    public function __construct(
        private CandidaturaService $candidaturaService
    ) {}

    public function index()
    {
        return view('candidaturas.index');
    }

    public function formulario(Request $request)
    {
        $tipo = $request->query('tipo');
        
        if (!in_array($tipo, ['conselho_diretor', 'conselho_fiscal'])) {
            return redirect()->route('candidaturas.index')
                ->with('error', 'Tipo de cargo inválido.');
        }

        return view('candidaturas.formulario', compact('tipo'));
    }

    public function store(CandidaturaRequest $request)
    {
        try {
            $this->candidaturaService->criar($request->validated());

            return redirect()->route('candidaturas.sucesso')
                ->with('success', 'Candidatura registrada com sucesso!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Erro ao registrar candidatura: ' . $e->getMessage());
        }
    }

    public function sucesso()
    {
        return view('candidaturas.sucesso');
    }
}