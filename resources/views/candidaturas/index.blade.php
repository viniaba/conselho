<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidaturas 2025</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            width: 100%;
        }
        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        .card-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: white;
        }
        .card h2 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 15px;
        }
        .card p {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.3s ease;
        }
        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Candidaturas 2025</h1>
            <p>Escolha o cargo para o qual deseja se candidatar</p>
        </div>

        <div class="cards">
            <div class="card">
                <div class="card-icon">📋</div>
                <h2>Conselho Diretor</h2>
                <p>Candidate-se para fazer parte do Conselho Diretor da Associação</p>
                <a href="{{ route('candidaturas.formulario', ['tipo' => 'conselho_diretor']) }}" class="btn">
                    Iniciar Candidatura
                </a>
            </div>

            <div class="card">
                <div class="card-icon">💼</div>
                <h2>Conselho Fiscal</h2>
                <p>Candidate-se para fazer parte do Conselho Fiscal da Associação</p>
                <a href="{{ route('candidaturas.formulario', ['tipo' => 'conselho_fiscal']) }}" class="btn">
                    Iniciar Candidatura
                </a>
            </div>
        </div>
    </div>
</body>
</html>