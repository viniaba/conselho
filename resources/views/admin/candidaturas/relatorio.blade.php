<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Candidatura</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }
        .header h1 {
            color: #667eea;
            font-size: 24px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        .header h2 {
            font-size: 16px;
            color: #666;
            font-weight: normal;
        }
        .photo-section {
            text-align: center;
            margin-bottom: 20px;
        }
        .photo-section img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 3px solid #667eea;
            border-radius: 8px;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-item {
            margin-bottom: 12px;
            padding: 10px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            page-break-inside: avoid;
        }
        .info-item label {
            font-weight: bold;
            color: #667eea;
            display: block;
            margin-bottom: 4px;
            font-size: 11px;
            text-transform: uppercase;
        }
        .info-item .value {
            font-size: 13px;
            color: #333;
        }
        .info-row {
            width: 100%;
            margin-bottom: 12px;
        }
        .info-col-50 {
            width: 48%;
            display: inline-block;
            vertical-align: top;
            margin-right: 2%;
        }
        .info-col-50:last-child {
            margin-right: 0;
        }
        .declarations {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border: 2px solid #667eea;
            border-radius: 8px;
            page-break-inside: avoid;
        }
        .declarations h3 {
            color: #667eea;
            margin-bottom: 12px;
            font-size: 14px;
            text-transform: uppercase;
        }
        .declaration-item {
            margin-bottom: 8px;
            padding: 8px;
            background: white;
            border-radius: 4px;
            font-size: 11px;
            line-height: 1.5;
            page-break-inside: avoid;
        }
        .declaration-item::before {
            content: "✓ ";
            color: #28a745;
            font-weight: bold;
            font-size: 14px;
            margin-right: 5px;
        }
        .signature-section {
            margin-top: 40px;
            text-align: center;
            page-break-inside: avoid;
        }
        .signature-line {
            border-top: 2px solid #333;
            width: 300px;
            margin: 30px auto 8px;
        }
        .signature-text {
            font-size: 11px;
            color: #666;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #667eea;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Ficha de Inscrição 2025</h1>
        <h2>{{ $candidatura->tipo_cargo == 'conselho_diretor' ? 'Conselho Diretor' : 'Conselho Fiscal' }}</h2>
    </div>

    @if($candidatura->foto_path)
    <div class="photo-section">
        <img src="{{ public_path('storage/' . $candidatura->foto_path) }}" alt="Foto">
    </div>
    @endif

    <div class="info-section">
        <div class="info-item">
            <label>Nome Completo</label>
            <div class="value">{{ $candidatura->nome }}</div>
        </div>

        <div class="info-row">
            <div class="info-col-50">
                <div class="info-item">
                    <label>Estado Civil</label>
                    <div class="value">{{ $candidatura->estado_civil }}</div>
                </div>
            </div>
            <div class="info-col-50">
                <div class="info-item">
                    <label>Data de Nascimento</label>
                    <div class="value">{{ $candidatura->data_nascimento->format('d/m/Y') }}</div>
                </div>
            </div>
        </div>

        <div class="info-row">
            <div class="info-col-50">
                <div class="info-item">
                    <label>RG</label>
                    <div class="value">{{ $candidatura->rg }}</div>
                </div>
            </div>
            <div class="info-col-50">
                <div class="info-item">
                    <label>CPF</label>
                    <div class="value">{{ $candidatura->cpf }}</div>
                </div>
            </div>
        </div>

        <div class="info-item">
            <label>Profissão</label>
            <div class="value">{{ $candidatura->profissao }}</div>
        </div>

        <div class="info-item">
            <label>Endereço</label>
            <div class="value">{{ $candidatura->endereco }}</div>
        </div>

        <div class="info-row">
            <div class="info-col-50">
                <div class="info-item">
                    <label>Quadra</label>
                    <div class="value">{{ $candidatura->quadra }}</div>
                </div>
            </div>
            <div class="info-col-50">
                <div class="info-item">
                    <label>Lote</label>
                    <div class="value">{{ $candidatura->lote }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="declarations">
        <h3>Declarações do Candidato</h3>
        
        <div class="declaration-item">
            Declaro estar em dia com minhas obrigações financeiras junto à Associação.
        </div>

        <div class="declaration-item">
            Declaro atender aos requisitos estatutários para candidatura.
        </div>

        <div class="declaration-item">
            Declaro não estar em litígio judicial contra a Associação.
        </div>

        <div class="declaration-item">
            @if($candidatura->tipo_cargo == 'conselho_diretor')
            Declaro não estar inelegível por perda de mandato ou renúncia ao cargo do Conselho Diretor, Conselho Fiscal ou Comitê Executivo nos últimos 4 anos.
            @else
            Declaro não estar inelegível por ter integrado o anterior ou atual Conselho Diretor, ser cônjuge ou parente até 3º grau consanguíneo ou afim, de membro do Conselho Diretor.
            @endif
        </div>
    </div>

    <div class="signature-section">
        <p style="margin-bottom: 8px;">Cuiabá - MT, {{ $candidatura->created_at->format('d/m/Y') }}</p>
        <div class="signature-line"></div>
        <p class="signature-text"><strong>{{ $candidatura->nome }}</strong></p>
        <p class="signature-text">ASSOCIADO TITULAR</p>
    </div>

    <div class="footer">
        <p><strong>Data de Registro da Candidatura:</strong> {{ $candidatura->created_at->format('d/m/Y H:i:s') }}</p>
        <p style="margin-top: 5px;">Documento gerado eletronicamente em {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>