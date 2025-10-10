<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CandidaturaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminCandidaturaController extends Controller
{
    public function __construct(
        private CandidaturaService $candidaturaService
    ) {
        // Middleware auth já aplicado nas rotas, mas pode adicionar aqui também
        // $this->middleware('auth');
    }

    public function index(Request $request)
    {
        try {
            $tipo = $request->query('tipo');
            
            $candidaturas = $tipo 
                ? $this->candidaturaService->listarPorTipo($tipo)
                : $this->candidaturaService->listarTodas();

            Log::info('Admin: Listagem de candidaturas acessada', [
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name,
                'tipo' => $tipo,
                'total' => $candidaturas->count()
            ]);

            return view('admin.candidaturas.index', compact('candidaturas', 'tipo'));
            
        } catch (\Exception $e) {
            Log::error('Erro ao listar candidaturas', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return back()->with('error', 'Erro ao carregar candidaturas: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $candidatura = $this->candidaturaService->buscarPorId($id);

            if (!$candidatura) {
                return redirect()->route('admin.candidaturas.index')
                    ->with('error', 'Candidatura não encontrada.');
            }

            Log::info('Admin: Candidatura visualizada', [
                'user_id' => auth()->id(),
                'candidatura_id' => $id
            ]);

            return view('admin.candidaturas.show', compact('candidatura'));
            
        } catch (\Exception $e) {
            Log::error('Erro ao visualizar candidatura', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('admin.candidaturas.index')
                ->with('error', 'Erro ao carregar candidatura.');
        }
    }

    public function gerarRelatorio($id)
    {
        try {
            $candidatura = $this->candidaturaService->buscarPorId($id);

            if (!$candidatura) {
                return redirect()->route('admin.candidaturas.index')
                    ->with('error', 'Candidatura não encontrada.');
            }

            $pdf = Pdf::loadView('admin.candidaturas.relatorio', compact('candidatura'))
                ->setPaper('a4', 'portrait');

            $nomeArquivo = 'candidatura_' . $candidatura->id . '_' . now()->format('YmdHis') . '.pdf';

            Log::info('PDF gerado', [
                'candidatura_id' => $id,
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name
            ]);

            return $pdf->download($nomeArquivo);
            
        } catch (\Exception $e) {
            Log::error('Erro ao gerar PDF', [
                'id' => $id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return redirect()->route('admin.candidaturas.index')
                ->with('error', 'Erro ao gerar relatório: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            if ($this->candidaturaService->excluir($id)) {
                Log::info('Candidatura excluída', [
                    'id' => $id,
                    'user_id' => auth()->id(),
                    'user_name' => auth()->user()->name
                ]);
                
                return redirect()->route('admin.candidaturas.index')
                    ->with('success', 'Candidatura excluída com sucesso!');
            }

            return redirect()->route('admin.candidaturas.index')
                ->with('error', 'Erro ao excluir candidatura.');
                
        } catch (\Exception $e) {
            Log::error('Erro ao excluir candidatura', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('admin.candidaturas.index')
                ->with('error', 'Erro ao excluir candidatura.');
        }
    }
}