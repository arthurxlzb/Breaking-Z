{{-- resultado.blade.php --}}
@php $r = $resultado['relaxado']; @endphp
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Breaking Z - O Produto Final</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0a0a0a;
            --bg-panel: #141414;
            --bg-input: #1f1f1f;
            --neon-green: #39ff14;
            --neon-green-dim: rgba(57, 255, 20, 0.1);
            --neon-blue: #00a8ff;
            --neon-blue-dim: rgba(0, 168, 255, 0.1);
            --neon-red: #ff3333;
            --text-main: #f0f0f0;
            --text-muted: #888888;
            --border-dark: #333333;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        /* Header & Stepper */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-dark);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .element-box {
            width: 45px;
            height: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: 'JetBrains Mono', monospace;
            font-weight: bold;
            border-radius: 4px;
        }

        .element-br {
            border: 2px solid var(--neon-green);
            color: var(--neon-green);
        }

        .element-z {
            border: 2px solid var(--neon-blue);
            color: var(--text-main);
        }

        .element-number {
            font-size: 0.5rem;
            align-self: flex-start;
            margin-left: 4px;
        }

        .element-symbol {
            font-size: 1.1rem;
            line-height: 1;
        }

        .title h1 {
            margin: 0;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .title p {
            margin: 0;
            font-size: 0.75rem;
            color: var(--neon-green);
            font-family: 'JetBrains Mono', monospace;
        }

        .stepper {
            display: flex;
            gap: 2rem;
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .step.active {
            color: var(--text-main);
        }

        .step-number {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 1px solid var(--text-muted);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.75rem;
        }

        .step.active .step-number {
            border-color: var(--neon-green);
            color: var(--bg-dark);
            background: var(--neon-green);
        }

        /* Layout */
        .main-wrapper {
            padding: 2rem;
            border: 2px solid var(--neon-blue);
            margin: 2rem;
            min-height: 65vh;
        }

        .setup-card {
            background-color: var(--bg-panel);
            border: 1px dashed var(--neon-blue);
            width: 100%;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-sizing: border-box;
        }

        /* Typography & Badges */
        .badge-green {
            color: var(--neon-green);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .badge-blue {
            color: var(--neon-blue);
            border: 1px solid var(--neon-blue);
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-family: 'JetBrains Mono';
        }

        .badge-red {
            color: var(--neon-red);
            border: 1px solid var(--neon-red);
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-family: 'JetBrains Mono';
        }

        h2 {
            color: var(--text-main);
            font-size: 1.5rem;
            margin-top: 0;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-dark);
            padding-bottom: 1rem;
        }

        h3 {
            color: var(--neon-blue);
            font-size: 1.1rem;
            margin-bottom: 1rem;
            font-family: 'JetBrains Mono', monospace;
        }

        /* Value Panels */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .value-panel {
            background: var(--bg-input);
            border: 1px solid var(--border-dark);
            padding: 1.5rem;
            border-radius: 6px;
        }

        .value-panel h4 {
            margin: 0 0 1rem 0;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .z-value {
            font-size: 2.5rem;
            font-family: 'JetBrains Mono', monospace;
            color: var(--neon-green);
            font-weight: bold;
            line-height: 1;
            margin-bottom: 1rem;
        }

        .x-vars {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .var-box {
            background: var(--bg-dark);
            border: 1px solid var(--border-dark);
            padding: 0.5rem 1rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.1rem;
            border-radius: 4px;
        }

        /* Tables */
        .table-responsive {
            overflow-x: auto;
            background: var(--bg-dark);
            border-radius: 6px;
            border: 1px solid var(--border-dark);
        }

        .simplex-table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.9rem;
            text-align: right;
        }

        .simplex-table th,
        .simplex-table td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border-dark);
            white-space: nowrap;
        }

        .simplex-table th {
            background-color: var(--bg-input);
            color: var(--neon-green);
            font-weight: bold;
            border-right: 1px solid var(--border-dark);
        }

        .simplex-table th:first-child {
            text-align: left;
        }

        .simplex-table td {
            border-right: 1px dashed #222;
        }

        .simplex-table tr:last-child td,
        .simplex-table tr:last-child th {
            border-bottom: none;
            color: var(--neon-green);
            font-weight: bold;
        }

        /* Buttons */
        .btn-primary {
            display: inline-block;
            padding: 1rem 2rem;
            background-color: var(--neon-green);
            color: var(--bg-dark);
            text-decoration: none;
            border-radius: 4px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.9rem;
            transition: 0.3s;
            letter-spacing: 1px;
        }

        .btn-primary:hover {
            box-shadow: 0 0 15px var(--neon-green-dim);
        }
    </style>
</head>

<body>

    <header>
        <div class="logo-container">
            <div class="element-box element-br"><span class="element-number">35</span><span class="element-symbol">Br</span></div>
            <div class="element-box element-z"><span class="element-number">99</span><span class="element-symbol">Z</span></div>
            <div class="title">
                <h1>Breaking Z</h1>
                <p>RESOLVEDOR SIMPLEX v1.0</p>
            </div>
        </div>
        <div class="stepper">
            <div class="step" id="step1-indicator">
                <div class="step-number">1</div>
                <div><strong>O Laboratório</strong><br><small>Preparação inicial</small></div>
            </div>
            <div class="step" id="step2-indicator">
                <div class="step-number">2</div>
                <div><strong>A Cozinha</strong><br><small>Entrada das fórmulas</small></div>
            </div>
            <div class="step active" id="step3-indicator">
                <div class="step-number">3</div>
                <div><strong>O Produto</strong><br><small>Solução e resultados</small></div>
            </div>
        </div>
    </header>

    <div class="main-wrapper">
        <div class="badge-green mb-4">💎 LOTE FINALIZADO — ISSO É CIÊNCIA!</div>

        <div class="setup-card" style="border-color: {{ $r['status'] === 'otimo' ? 'var(--neon-green)' : 'var(--neon-blue)' }};">
            <h2 style="color: var(--text-main);">STATUS DA REAÇÃO: <span style="color: var(--neon-green); text-transform: uppercase;">{{ $r['status'] }}</span></h2>

            @if ($r['status'] === 'otimo')
            <div class="dashboard-grid">
                <!-- Solução Relaxada -->
                <div class="value-panel">
                    <h4>🧪 SOLUÇÃO ÓTIMA (RELAXADA)</h4>
                    <div class="z-value">Z = {{ round($r['z'], 4) }}</div>
                    <div class="x-vars">
                        @foreach ($r['x'] as $j => $v)
                        <div class="var-box">X<sub>{{ $j + 1 }}</sub> = {{ round($v, 4) }}</div>
                        @endforeach
                    </div>
                    @if ($r['multiplas'])
                    <div style="margin-top: 1rem; color: #ffcc00; font-size: 0.85rem; font-weight: bold;">⚠ SOLUÇÃO MÚLTIPLA DETECTADA</div>
                    @if ($r['alternativa'])
                    <div style="margin-top: 0.5rem; font-size: 0.85rem; color: var(--text-muted);">
                        Alternativa: Z = {{ round($r['alternativa']['z'], 4) }} <br>
                        @foreach ($r['alternativa']['x'] as $j => $v) x{{ $j + 1 }} = {{ round($v, 4) }} &nbsp; @endforeach
                    </div>
                    @endif
                    @endif
                </div>

                <!-- Solução Branch and Bound -->
                <div class="value-panel" style="border-color: var(--neon-blue);">
                    <h4>💎 SOLUÇÃO INTEIRA (RAMIFICAÇÃO E LIMITAÇÃO)</h4>
                    @php $in = $resultado['inteiro']; @endphp
                    @if ($in['status'] === 'otimo')
                    <div class="z-value" style="color: var(--neon-blue);">Z = {{ $in['z'] }}</div>
                    <div class="x-vars mb-2">
                        @foreach ($in['x'] as $j => $v)
                        <div class="var-box">X<sub>{{ $j + 1 }}</sub> = {{ $v }}</div>
                        @endforeach
                    </div>
                    <div style="margin-top: 1rem; font-size: 0.8rem; color: var(--neon-blue); font-family: 'JetBrains Mono';">NÓS PROCESSADOS: {{ $in['nos'] }}</div>
                    @else
                    <div style="color: var(--neon-red); margin-top: 1rem;">NENHUMA SOLUÇÃO INTEIRA VIÁVEL. Nem toda receita chega ao produto final.</div>
                    @endif
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Arredondamento e Preços Sombra -->
                <div class="value-panel">
                    <h4>⚖️ ESTRATÉGIAS DE ARREDONDAMENTO</h4>
                    @php $s = $resultado['arredondamento']['simples']; $mb = $resultado['arredondamento']['melhor']; @endphp

                    <p style="margin: 0 0 0.5rem 0; font-family: 'JetBrains Mono'; font-size: 0.9rem;">
                        <strong>Simples:</strong> Z = {{ $s['z'] }}
                        <span class="{{ $s['viavel'] ? 'badge-blue' : 'badge-red' }}">{{ $s['viavel'] ? 'VIÁVEL' : 'INVIÁVEL' }}</span>
                    </p>
                    <p style="margin: 0 0 1rem 0; font-family: 'JetBrains Mono'; font-size: 0.85rem; color: var(--text-muted);">
                        @foreach ($s['x'] as $j => $v) x{{ $j + 1 }} = {{ $v }} &nbsp; @endforeach
                    </p>

                    @if ($mb)
                    <hr style="border: 0; border-top: 1px solid var(--border-dark); margin: 1rem 0;">
                    <p style="margin: 0 0 0.5rem 0; font-family: 'JetBrains Mono'; font-size: 0.9rem;">
                        <strong>Melhor (Piso/Teto):</strong> Z = {{ $mb['z'] }}
                    </p>
                    <p style="margin: 0; font-family: 'JetBrains Mono'; font-size: 0.85rem; color: var(--text-muted);">
                        @foreach ($mb['x'] as $j => $v) x{{ $j + 1 }} = {{ $v }} &nbsp; @endforeach
                    </p>
                    @endif
                </div>

                <div class="value-panel">
                    <h4>📉 PREÇOS-SOMBRA</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; font-family: 'JetBrains Mono'; font-size: 0.95rem;">
                        @foreach ($r['precos_sombra'] as $i => $y)
                        <li style="padding: 0.5rem 0; border-bottom: 1px dashed var(--border-dark);">
                            Restrição {{ $i + 1 }}: <span style="color: var(--neon-blue); float: right;">{{ $y }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>

        <!-- Histórico de Quadros -->
        <div class="setup-card" style="background: transparent; padding: 0; border: none;">
            <h2>HISTÓRICO DA REAÇÃO (QUADROS SIMPLEX)</h2>

            @foreach ($r['historico'] as $h)
            <div style="background: var(--bg-panel); border: 1px solid var(--border-dark); border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem;">
                <h3>ITERAÇÃO Nº{{ $h['iteracao'] }}
                    @if ($h['entra'])
                    <span style="float: right; font-size: 0.8rem; color: var(--text-muted);">
                        [ ENTRA: <strong style="color: var(--neon-blue);">{{ $h['entra'] }}</strong> | SAI: <strong style="color: var(--neon-red);">{{ $h['sai'] }}</strong> ]
                    </span>
                    @endif
                </h3>

                <div class="table-responsive">
                    <table class="simplex-table">
                        <thead>
                            <tr>
                                <th>Base</th>
                                @foreach ($h['colunas'] as $col)
                                <th>{{ $col }}</th>
                                @endforeach
                                <th>b</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($h['linhas'] as $i => $linha)
                            <tr>
                                <th>{{ $i < count($h['base']) ? $h['base'][$i] : 'Z' }}</th>
                                @foreach ($linha as $v)
                                <td>{{ $v }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach
        </div>

        @if ($resultado['relaxado']['status'] === 'otimo')
        @include('simplex.dual', ['resultado' => $resultado])
        @endif

        @if ($resultado['relaxado']['status'] === 'otimo')
        <div class="setup-card">
            @include('simplex._grafico', ['entrada' => $entrada, 'resultado' => $resultado])
        </div>
        @endif

        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 3rem;">
            <a href="{{ route('simplex.index') }}" class="btn-primary">Voltar e ajustar a fórmula</a>
            <a href="{{ route('simplex.limpar') }}" class="btn-primary" style="background: transparent; color: var(--text-muted); border: 1px solid var(--border-dark);">Começar uma nova produção</a>
        </div>
    </div>

</body>

</html>