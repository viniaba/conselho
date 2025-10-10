<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes da Candidatura</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            color: #333;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: opacity 0.3s;
            margin-left: 10px;
        }
        .btn:hover {
            opacity: 0.8;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .profile-section {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 2px solid #f0f0f0;
        }
        .profile-photo {
            flex-shrink: 0;
        }
        .profile-photo img {
            width: 150px;
            height: 150px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .profile-info {
            flex: 1;
        }
        .profile-info h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .badge-primary {
            background: #e3f2fd;
            color: #1976d2;
        }
        .badge-success {
            background: #e8f5e9;
            color: #388e3c;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .info-item label {
            display: block;
            color: #666;
            font-size: 0.875rem;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .info-item .value {
            color: #333;
            font-size: 1rem;
        }
        .declarations {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }
        .declarations h3 {
            color: #333;
            margin-bottom: 15px;
        }
        .declaration-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 12px;
            padding: 10px;
            background: white;
            border-radius: 6px;
        }
        .declaration-item .icon {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        .declaration-item .text {
            color: #555;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <!-- Navbar com Breeze -->
    <nav style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <a href="{{ route('admin.candidaturas.index') }}" style="color: white; font-size: 1.5rem; font-weight: 600; text-decoration: none;">
            Sistema de Candidaturas
        </a>
        <div style="display: flex; gap: 2rem; align-items: center;">
            <a href="{{ route('candidaturas.index') }}" style="color: white; text-decoration: none;">Site Público</a>
            <span style="color: white;">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" style="background: rgba(255,255,255,0.2); color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer;">Sair</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <h1>Detalhes da Candidatura</h1>
            <div>
                <a href="{{ route('admin.candidaturas.index') }}" class="btn btn-secondary">Voltar</a>
                <a href="{{ route('admin.candidaturas.relatorio', $candidatura->id) }}" class="btn btn-success">Gerar PDF</a>
            </div>
        </div>

        <div class="card">
            <div class="profile-section">
                <div class="profile-photo">
                    @if($candidatura->foto_path)
                    <img src="{{ asset('storage/' . $candidatura->foto_path) }}" alt="Foto do candidato">
                    @else
                    <div style="width: 150px; height: 150px; background: #ddd; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">👤</div>
                    @endif
                </div>
                <div class="profile-info">
                    <h2>{{ $candidatura->nome }}</h2>
                    <span class="badge {{ $candidatura->tipo_cargo == 'conselho_diretor' ? 'badge-primary' : 'badge-success' }}">
                        {{ $candidatura->tipo_cargo_formatado }}
                    </span>
                    <p style="color: #666; margin-top: 10px;">
                        <strong>Candidatura registrada em:</strong> {{ $candidatura->created_at->format('d/m/Y') }} às {{ $candidatura->created_at->format('H:i') }}
                    </p>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <label>Estado Civil</label>
                    <div class="value">{{ $candidatura->estado_civil }}</div>
                </div>
                <div class="info-item">
                    <label>Data de Nascimento</label>
                    <div class="value">{{ $candidatura->data_nascimento->format('d/m/Y') }}</div>
                </div>
                <div class="info-item">
                    <label>RG</label>
                    <div class="value">{{ $candidatura->rg }}</div>
                </div>
                <div class="info-item">
                    <label>CPF</label>
                    <div class="value">{{ $candidatura->cpf }}</div>
                </div>
                <div class="info-item">
                    <label>Profissão</label>
                    <div class="value">{{ $candidatura->profissao }}</div>
                </div>
                <div class="info-item">
                    <label>Endereço</label>
                    <div class="value">{{ $candidatura->endereco }}</div>
                </div>
                <div class="info-item">
                    <label>Quadra</label>
                    <div class="value">{{ $candidatura->quadra }}</div>
                </div>
                <div class="info-item">
                    <label>Lote</label>
                    <div class="value">{{ $candidatura->lote }}</div>
                </div>
            </div>

            <div class="declarations">
                <h3>Declarações</h3>
                <div class="declaration-item">
                    <span class="icon">{{ $candidatura->declara_obrigacoes_financeiras ? '✓' : '✗' }}</span>
                    <span class="text">Declara estar em dia com as obrigações financeiras junto à Associação</span>
                </div>
                <div class="declaration-item">
                    <span class="icon">{{ $candidatura->declara_requisitos_estatutarios ? '✓' : '✗' }}</span>
                    <span class="text">Declara atender aos requisitos estatutários para candidatura</span>
                </div>
                <div class="declaration-item">
                    <span class="icon">{{ $candidatura->declara_sem_litigio ? '✓' : '✗' }}</span>
                    <span class="text">Declara não estar em litígio judicial contra a Associação</span>
                </div>
                <div class="declaration-item">
                    <span class="icon">{{ $candidatura->declara_elegibilidade ? '✓' : '✗' }}</span>
                    <span class="text">
                        @if($candidatura->tipo_cargo == 'conselho_diretor')
                        Declara não estar inelegível por perda de mandato ou renúncia ao cargo do Conselho Diretor, Conselho Fiscal ou Comitê Executivo nos últimos 4 anos
                        @else
                        Declara não estar inelegível por ter integrado o anterior ou atual Conselho Diretor, ser cônjuge ou parente até 3º grau consanguíneo ou afim, de membro do Conselho Diretor
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>