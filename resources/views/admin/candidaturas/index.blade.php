<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Candidaturas - Sistema de Candidaturas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-bottom: 40px;
        }
        
        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }
        .navbar-menu {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }
        .navbar-link {
            color: #667eea;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
        }
        .navbar-link:hover {
            background: rgba(102, 126, 234, 0.1);
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.5rem 1rem;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50px;
        }
        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .btn-logout {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        .btn-logout:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        
        /* Container */
        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        /* Header Card */
        .header-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .header-card h1 {
            color: #333;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .header-card h1::before {
            content: "📋";
            font-size: 2rem;
        }
        
        /* Filters */
        .filters {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 0.8rem 1.5rem;
            border: 2px solid transparent;
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 0.95rem;
        }
        .filter-btn:hover {
            background: rgba(102, 126, 234, 0.2);
            transform: translateY(-2px);
        }
        .filter-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        /* Alerts */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 500;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .alert-success {
            background: #d4edda;
            border-left: 4px solid #28a745;
            color: #155724;
        }
        .alert-success::before {
            content: "✓";
            font-size: 1.5rem;
            color: #28a745;
        }
        .alert-danger {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            color: #721c24;
        }
        .alert-danger::before {
            content: "✗";
            font-size: 1.5rem;
            color: #dc3545;
        }
        
        /* Stats Cards */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0,0,0,0.15);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .stat-card h3 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
        .stat-card p {
            color: #666;
            font-size: 1rem;
            font-weight: 500;
        }
        
        /* Table Card */
        .table-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        th {
            padding: 1.2rem 1.5rem;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
        }
        tbody tr {
            transition: all 0.3s;
        }
        tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }
        .avatar {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            object-fit: cover;
            border: 3px solid #f0f0f0;
            transition: all 0.3s;
        }
        .avatar:hover {
            border-color: #667eea;
            transform: scale(1.1);
        }
        .avatar-placeholder {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        .badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .badge-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        /* Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        .btn {
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s;
            white-space: nowrap;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn::before {
            font-size: 1rem;
        }
        .btn-primary::before {
            content: "👁️";
        }
        .btn-success::before {
            content: "📄";
        }
        .btn-danger::before {
            content: "🗑️";
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #666;
        }
        .empty-state-icon {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            opacity: 0.5;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        .empty-state h3 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 0.8rem;
        }
        .empty-state p {
            color: #666;
            margin-bottom: 1.5rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-content {
                flex-direction: column;
                gap: 1rem;
            }
            .stats {
                grid-template-columns: 1fr;
            }
            .action-buttons {
                flex-direction: column;
            }
            table {
                font-size: 0.85rem;
            }
            th, td {
                padding: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-content">
            <a href="{{ route('admin.candidaturas.index') }}" class="navbar-brand">
                Sistema de Candidaturas
            </a>
            
            <div class="navbar-menu">
                <a href="{{ route('candidaturas.index') }}" class="navbar-link">
                    🏠 Site Público
                </a>
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span style="color: #667eea; font-weight: 600;">{{ Auth::user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Container -->
    <div class="container">
        <!-- Header -->
        <div class="header-card">
            <h1>Gerenciar Candidaturas</h1>
            <div class="filters">
                <a href="{{ route('admin.candidaturas.index') }}" 
                   class="filter-btn {{ !$tipo ? 'active' : '' }}">
                    📊 Todas as Candidaturas
                </a>
                <a href="{{ route('admin.candidaturas.index', ['tipo' => 'conselho_diretor']) }}" 
                   class="filter-btn {{ $tipo == 'conselho_diretor' ? 'active' : '' }}">
                    👔 Conselho Diretor
                </a>
                <a href="{{ route('admin.candidaturas.index', ['tipo' => 'conselho_fiscal']) }}" 
                   class="filter-btn {{ $tipo == 'conselho_fiscal' ? 'active' : '' }}">
                    💼 Conselho Fiscal
                </a>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        <!-- Stats -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <h3>{{ $candidaturas->count() }}</h3>
                <p>Total de Candidaturas</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👔</div>
                <h3>{{ $candidaturas->where('tipo_cargo', 'conselho_diretor')->count() }}</h3>
                <p>Conselho Diretor</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💼</div>
                <h3>{{ $candidaturas->where('tipo_cargo', 'conselho_fiscal')->count() }}</h3>
                <p>Conselho Fiscal</p>
            </div>
        </div>

        <!-- Table -->
        <div class="table-card">
            @if($candidaturas->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Cargo</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($candidaturas as $candidatura)
                    <tr>
                        <td>
                            @if($candidatura->foto_path)
                            <img src="{{ asset('storage/' . $candidatura->foto_path) }}" alt="Foto" class="avatar">
                            @else
                            <div class="avatar-placeholder">👤</div>
                            @endif
                        </td>
                        <td><strong style="color: #333;">{{ $candidatura->nome }}</strong></td>
                        <td style="color: #666;">{{ $candidatura->cpf }}</td>
                        <td>
                            <span class="badge {{ $candidatura->tipo_cargo == 'conselho_diretor' ? 'badge-primary' : 'badge-success' }}">
                                {{ $candidatura->tipo_cargo == 'conselho_diretor' ? 'Conselho Diretor' : 'Conselho Fiscal' }}
                            </span>
                        </td>
                        <td style="color: #666;">{{ $candidatura->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.candidaturas.show', $candidatura->id) }}" class="btn btn-primary">
                                    Ver
                                </a>
                                <a href="{{ route('admin.candidaturas.relatorio', $candidatura->id) }}" class="btn btn-success">
                                    PDF
                                </a>
                                <form action="{{ route('admin.candidaturas.destroy', $candidatura->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('⚠️ Tem certeza que deseja excluir esta candidatura?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <div class="empty-state-icon">📋</div>
                <h3>Nenhuma candidatura encontrada</h3>
                <p>{{ $tipo ? 'Não há candidaturas para este filtro no momento.' : 'Ainda não há candidaturas registradas no sistema.' }}</p>
                @if($tipo)
                <a href="{{ route('admin.candidaturas.index') }}" class="filter-btn active">
                    Ver todas as candidaturas
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>
</body>
</html>