<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CandidaturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tipo_cargo' => 'required|in:conselho_diretor,conselho_fiscal',
            'nome' => 'required|string|max:255',
            'estado_civil' => 'required|string|max:50',
            'data_nascimento' => 'required|date|before:today',
            'rg' => 'required|string|max:20',
            'cpf' => 'required|string|size:14|regex:/^\d{3}\.\d{3}\.\d{3}-\d{2}$/',
            'profissao' => 'required|string|max:100',
            'endereco' => 'required|string|max:255',
            'quadra' => 'required|string|max:10',
            'lote' => 'required|string|max:10',
            'declara_obrigacoes_financeiras' => 'required|accepted',
            'declara_requisitos_estatutarios' => 'required|accepted',
            'declara_sem_litigio' => 'required|accepted',
            'declara_elegibilidade' => 'required|accepted',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'tipo_cargo.required' => 'O tipo de cargo é obrigatório.',
            'nome.required' => 'O nome é obrigatório.',
            'estado_civil.required' => 'O estado civil é obrigatório.',
            'data_nascimento.required' => 'A data de nascimento é obrigatória.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',
            'rg.required' => 'O RG é obrigatório.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.regex' => 'O CPF deve estar no formato: 000.000.000-00',
            'profissao.required' => 'A profissão é obrigatória.',
            'endereco.required' => 'O endereço é obrigatório.',
            'quadra.required' => 'A quadra é obrigatória.',
            'lote.required' => 'O lote é obrigatório.',
            'declara_obrigacoes_financeiras.accepted' => 'Você deve declarar estar em dia com as obrigações financeiras.',
            'declara_requisitos_estatutarios.accepted' => 'Você deve declarar atender aos requisitos estatutários.',
            'declara_sem_litigio.accepted' => 'Você deve declarar não estar em litígio judicial.',
            'declara_elegibilidade.accepted' => 'Você deve declarar atender aos requisitos de elegibilidade.',
            'foto.required' => 'A foto é obrigatória.',
            'foto.image' => 'O arquivo deve ser uma imagem.',
            'foto.mimes' => 'A foto deve ser nos formatos: jpeg, png ou jpg.',
            'foto.max' => 'A foto não pode ter mais de 2MB.',
        ];
    }
}