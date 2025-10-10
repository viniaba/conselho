<?php

namespace App\Services;

use App\Models\Candidatura;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CandidaturaService
{
    public function criar(array $dados): Candidatura
    {
        if (isset($dados['foto']) && $dados['foto'] instanceof UploadedFile) {
            $dados['foto_path'] = $this->salvarFoto($dados['foto']);
            unset($dados['foto']);
        }

        $dados['data_candidatura'] = now();

        return Candidatura::create($dados);
    }

    public function listarPorTipo(string $tipo): \Illuminate\Database\Eloquent\Collection
    {
        return Candidatura::where('tipo_cargo', $tipo)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function buscarPorId(int $id): ?Candidatura
    {
        return Candidatura::find($id);
    }

    public function listarTodas(): \Illuminate\Database\Eloquent\Collection
    {
        return Candidatura::orderBy('created_at', 'desc')->get();
    }

    private function salvarFoto(UploadedFile $foto): string
    {
        $nomeOriginal = pathinfo($foto->getClientOriginalName(), PATHINFO_FILENAME);
        $extensao = $foto->getClientOriginalExtension();
        $nomeArquivo = Str::slug($nomeOriginal) . '_' . time() . '.' . $extensao;
        
        return $foto->storeAs('candidaturas/fotos', $nomeArquivo, 'public');
    }

    public function excluir(int $id): bool
    {
        $candidatura = $this->buscarPorId($id);
        
        if (!$candidatura) {
            return false;
        }

        if ($candidatura->foto_path) {
            Storage::disk('public')->delete($candidatura->foto_path);
        }

        return $candidatura->delete();
    }
}