<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Candidatura</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #333;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .header p {
            color: #666;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-danger {
            background: #fee;
            border-left: 4px solid #f00;
            color: #c00;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .required {
            color: #e74c3c;
        }
        input[type="text"],
        input[type="date"],
        input[type="file"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .checkbox-group {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .checkbox-group h3 {
            color: #333;
            margin-bottom: 15px;
        }
        .checkbox-item {
            margin-bottom: 15px;
        }
        .checkbox-item label {
            display: flex;
            align-items: flex-start;
            font-weight: normal;
            cursor: pointer;
        }
        .checkbox-item input[type="checkbox"] {
            width: auto;
            margin-right: 10px;
            margin-top: 3px;
        }
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .error-text {
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Inscrição para Cargo de Membro do {{ $tipo == 'conselho_diretor' ? 'Conselho Diretor' : 'Conselho Fiscal' }} - 2025</h1>
            <p>Preencha todos os campos obrigatórios</p>
        </div>

        @if($errors->any())
        <div class="alert alert-danger">
            <strong>Atenção!</strong> Corrija os erros abaixo:
            <ul style="margin-top: 10px; padding-left: 20px;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('candidaturas.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="tipo_cargo" value="{{ $tipo }}">

            <div class="form-group">
                <label>Nome Completo <span class="required">*</span></label>
                <input type="text" name="nome" value="{{ old('nome') }}" required>
                @error('nome')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Estado Civil <span class="required">*</span></label>
                    <select name="estado_civil" required>
                        <option value="">Selecione</option>
                        <option value="Solteiro(a)" {{ old('estado_civil') == 'Solteiro(a)' ? 'selected' : '' }}>Solteiro(a)</option>
                        <option value="Casado(a)" {{ old('estado_civil') == 'Casado(a)' ? 'selected' : '' }}>Casado(a)</option>
                        <option value="Divorciado(a)" {{ old('estado_civil') == 'Divorciado(a)' ? 'selected' : '' }}>Divorciado(a)</option>
                        <option value="Viúvo(a)" {{ old('estado_civil') == 'Viúvo(a)' ? 'selected' : '' }}>Viúvo(a)</option>
                    </select>
                    @error('estado_civil')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>Data de Nascimento <span class="required">*</span></label>
                    <input type="date" name="data_nascimento" value="{{ old('data_nascimento') }}" required>
                    @error('data_nascimento')<span class="error-text">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>RG <span class="required">*</span></label>
                    <input type="text" name="rg" value="{{ old('rg') }}" required>
                    @error('rg')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>CPF <span class="required">*</span></label>
                    <input type="text" name="cpf" value="{{ old('cpf') }}" placeholder="000.000.000-00" required>
                    @error('cpf')<span class="error-text">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group">
                <label>Profissão <span class="required">*</span></label>
                <input type="text" name="profissao" value="{{ old('profissao') }}" required>
                @error('profissao')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label>Endereço <span class="required">*</span></label>
                <input type="text" name="endereco" value="{{ old('endereco') }}" required>
                @error('endereco')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Quadra <span class="required">*</span></label>
                    <input type="text" name="quadra" value="{{ old('quadra') }}" required>
                    @error('quadra')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>Lote <span class="required">*</span></label>
                    <input type="text" name="lote" value="{{ old('lote') }}" required>
                    @error('lote')<span class="error-text">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group">
                <label>Foto 3x4 <span class="required">*</span></label>
                <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg" required>
                <small style="color: #666; display: block; margin-top: 5px;">Formatos aceitos: JPG, JPEG, PNG. Tamanho máximo: 2MB</small>
                @error('foto')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="checkbox-group">
                <h3>Declarações Obrigatórias</h3>
                
                <div class="checkbox-item">
                    <label>
                        <input type="checkbox" name="declara_obrigacoes_financeiras" value="1" {{ old('declara_obrigacoes_financeiras') ? 'checked' : '' }} required>
                        <span>Declaro estar em dia com minhas obrigações financeiras junto à Associação.</span>
                    </label>
                    @error('declara_obrigacoes_financeiras')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="checkbox-item">
                    <label>
                        <input type="checkbox" name="declara_requisitos_estatutarios" value="1" {{ old('declara_requisitos_estatutarios') ? 'checked' : '' }} required>
                        <span>Declaro atender aos requisitos estatutários para candidatura.</span>
                    </label>
                    @error('declara_requisitos_estatutarios')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="checkbox-item">
                    <label>
                        <input type="checkbox" name="declara_sem_litigio" value="1" {{ old('declara_sem_litigio') ? 'checked' : '' }} required>
                        <span>Declaro não estar em litígio judicial contra a Associação.</span>
                    </label>
                    @error('declara_sem_litigio')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="checkbox-item">
                    <label>
                        <input type="checkbox" name="declara_elegibilidade" value="1" {{ old('declara_elegibilidade') ? 'checked' : '' }} required>
                        <span>
                            @if($tipo == 'conselho_diretor')
                            Declaro não estar inelegível por perda de mandato ou renúncia ao cargo do Conselho Diretor, Conselho Fiscal ou Comitê Executivo nos últimos 4 anos.
                            @else
                            Declaro não estar inelegível por ter integrado o anterior ou atual Conselho Diretor, ser cônjuge ou parente até 3º grau consanguíneo ou afim, de membro do Conselho Diretor.
                            @endif
                        </span>
                    </label>
                    @error('declara_elegibilidade')<span class="error-text">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="btn-group">
                <a href="{{ route('candidaturas.index') }}" class="btn btn-secondary">Voltar</a>
                <button type="submit" class="btn btn-primary">Enviar Candidatura</button>
            </div>
        </form>
    </div>

    <script>
        // Máscara para CPF
        document.querySelector('input[name="cpf"]').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                e.target.value = value;
            }
        });
    </script>
</body>
</html>