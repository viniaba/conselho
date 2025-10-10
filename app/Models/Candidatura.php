<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidatura extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tipo_cargo',
        'nome',
        'estado_civil',
        'data_nascimento',
        'rg',
        'cpf',
        'profissao',
        'endereco',
        'quadra',
        'lote',
        'declara_obrigacoes_financeiras',
        'declara_requisitos_estatutarios',
        'declara_sem_litigio',
        'declara_elegibilidade',
        'foto_path',
        'data_candidatura',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'data_candidatura' => 'datetime',
        'declara_obrigacoes_financeiras' => 'boolean',
        'declara_requisitos_estatutarios' => 'boolean',
        'declara_sem_litigio' => 'boolean',
        'declara_elegibilidade' => 'boolean',
    ];

    public function getTipoCargoFormatadoAttribute(): string
    {
        return match($this->tipo_cargo) {
            'conselho_diretor' => 'Conselho Diretor',
            'conselho_fiscal' => 'Conselho Fiscal',
            default => $this->tipo_cargo,
        };
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto_path ? asset('storage/' . $this->foto_path) : null;
    }
}