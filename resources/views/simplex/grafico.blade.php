<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Breaking Z - Graphical Solution</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Mesmas variáveis e base do css anterior para manter a consistência */
        :root {
            --bg-dark: #0a0a0a; --bg-panel: #141414; --bg-input: #1f1f1f;
            --neon-green: #39ff14; --neon-green-dim: rgba(57, 255, 20, 0.2);
            --neon-blue: #00a8ff; --neon-blue-dim: rgba(0, 168, 255, 0.2);
            --text-main: #f0f0f0; --text-muted: #888888; --border-dark: #333333;
        }
        body { background-color: var(--bg-dark); color: var(--text-main); font-family: 'Inter', sans-serif; margin: 0; }
        
        header { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 2rem; border-bottom: 1px solid var(--border-dark); }
        .logo-container { display: flex; align-items: center; gap: 12px; }
        .element-box { width: 45px; height: 45px; display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: 'JetBrains Mono', monospace; font-weight: bold; border-radius: 4px; }
        .element-br { border: 2px solid var(--neon-green); color: var(--neon-green); }
        .element-z { border: 2px solid var(--neon-blue); color: var(--text-main); }
        .element-number { font-size: 0.5rem; align-self: flex-start; margin-left: 4px; }
        .element-symbol { font-size: 1.1rem; line-height: 1; }
        .title h1 { margin: 0; font-size: 1.1rem; text-transform: uppercase; letter-spacing: 1px; }
        .title p { margin: 0; font-size: 0.75rem; color: var(--neon-green); font-family: 'JetBrains Mono', monospace; }
        
        .main-wrapper { padding: 2rem; border: 2px solid var(--neon-blue); margin: 2rem; min-height: 65vh; }
        .setup-card { background-color: var(--bg-panel); border: 1px dashed var(--neon-blue); width: 100%; padding: 2rem; border-radius: 8px; box-sizing: border-box; }
        .badge-green { color: var(--neon-green); font-size: 0.75rem; font-weight: 700; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 5px; text-transform: uppercase; margin-bottom: 1rem; }
        
        .chart-container { position: relative; height: 60vh; width: 100%; margin-top: 1rem; background: var(--bg-dark); border: 1px solid var(--border-dark); border-radius: 8px; padding: 1rem; box-sizing: border-box; }
        
        .dashboard-grid { display: grid; grid-template-columns: 1fr 3fr; gap: 2rem; }
        .value-panel { background: var(--bg-input); border: 1px solid var(--border-dark); padding: 1.5rem; border-radius: 6px; height: fit-content; }
        .value-panel h4 { margin: 0 0 1rem 0; font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted); }
        .z-value { font-size: 2.5rem; font-family: 'JetBrains Mono', monospace; color: var(--neon-green); font-weight: bold; margin-bottom: 1rem; }
        
        .btn-primary { display: inline-block; padding: 1rem 2rem; background-color: var(--neon-green); color: var(--bg-dark); text-decoration: none; border-radius: 4px; font-weight: 700; text-transform: uppercase; font-size: 0.9rem; margin-top: 1.5rem; width: 100%; text-align: center; box-sizing: border-box; }
    </style>
</head>
<body>

<header>
    <div class="logo-container">
        <div class="element-box element-br"><span class="element-number">35</span><span class="element-symbol">Br</span></div>
        <div class="element-box element-z"><span class="element-number">99</span><span class="element-symbol">Z</span></div>
        <div class="title">
            <h1>Breaking Z</h1>
            <p>SIMPLEX SOLVER v1.0</p>
        </div>
    </div>
    <div style="color: var(--neon-green); font-family: 'JetBrains Mono'; font-size: 0.9rem;">
        [ GRAPHICAL METHOD ENGAGED ]
    </div>
</header>

<div class="main-wrapper">
    <div class="badge-green mb-4">📈 THE PRODUCT VISUALIZATION</div>
    
    <div class="setup-card">
        <div class="dashboard-grid">
            
            <!-- Painel Lateral de Resultados Gráficos -->
            <div class="value-panel">
                <h4>🎯 PONTO ÓTIMO (X, Y)</h4>
                <!-- Dados dinâmicos do backend Laravel viriam aqui -->
                <div class="z-value" style="font-size: 1.5rem; color: var(--text-main);">
                    X₁ = {{ $resultado['x'][0] ?? '4.00' }}<br>
                    X₂ = {{ $resultado['x'][1] ?? '3.50' }}
                </div>
                
                <hr style="border-color: var(--border-dark); margin: 1.5rem 0;">
                
                <h4>MAX Z</h4>
                <div class="z-value">Z = {{ $resultado['z'] ?? '28.5' }}</div>
                
                <a href="{{ route('simplex.index') ?? '#' }}" class="btn-primary">BACK TO LAB</a>
            </div>

            <!-- Gráfico Chart.js -->
            <div>
                <h2 style="color: var(--text-main); margin-top: 0; font-size: 1.2rem;">REGIÃO VIÁVEL (FEASIBLE REGION)</h2>
                <div class="chart-container">
                    <canvas id="simplexChart"></canvas>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script>
    // Configuração do Chart.js para simular a região viável na cor neon
    const ctx = document.getElementById('simplexChart').getContext('2d');
    
    // Gradiente para a área viável (Feasible Region)
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(0, 168, 255, 0.4)'); // Neon Blue Dim
    gradient.addColorStop(1, 'rgba(0, 168, 255, 0.05)');

    new Chart(ctx, {
        type: 'scatter',
        data: {
            datasets: [
                {
                    label: 'Região Viável',
                    // Polígono da região viável (backend passará os vértices)
                    data: [
                        {x: 0, y: 0},
                        {x: 0, y: 5},
                        {x: 4, y: 3.5}, // Ponto Ótimo
                        {x: 6, y: 0},
                        {x: 0, y: 0}
                    ],
                    backgroundColor: gradient,
                    borderColor: '#00a8ff',
                    borderWidth: 2,
                    showLine: true,
                    fill: true,
                    pointRadius: 0
                },
                {
                    label: 'Ponto Ótimo (Produto Final)',
                    data: [{x: 4, y: 3.5}],
                    backgroundColor: '#39ff14',
                    borderColor: '#fff',
                    borderWidth: 2,
                    pointRadius: 8,
                    pointHoverRadius: 10
                },
                {
                    label: 'Restrição 1',
                    data: [{x: 0, y: 6.5}, {x: 8.5, y: 0}],
                    borderColor: '#333333',
                    borderWidth: 1.5,
                    borderDash: [5, 5],
                    showLine: true,
                    pointRadius: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: '#888888', font: { family: 'JetBrains Mono' } } },
                tooltip: { backgroundColor: '#141414', titleColor: '#39ff14', bodyFont: { family: 'JetBrains Mono' }, padding: 10, borderColor: '#333', borderWidth: 1 }
            },
            scales: {
                x: { 
                    grid: { color: '#222222' }, 
                    ticks: { color: '#888888' },
                    title: { display: true, text: 'X1', color: '#00a8ff', font: { family: 'JetBrains Mono', weight: 'bold' } }
                },
                y: { 
                    grid: { color: '#222222' }, 
                    ticks: { color: '#888888' },
                    title: { display: true, text: 'X2', color: '#00a8ff', font: { family: 'JetBrains Mono', weight: 'bold' } }
                }
            }
        }
    });
</script>

</body>
</html>