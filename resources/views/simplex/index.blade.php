{{-- index.blade.php --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Breaking Z - Resolvedor Simplex</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0a0a0a;
            --bg-panel: #141414;
            --bg-input: #1f1f1f;
            --neon-green: #39ff14;
            --neon-green-dim: rgba(57, 255, 20, 0.1);
            --neon-blue: #00a8ff;
            --text-main: #f0f0f0;
            --text-muted: #888888;
            --border-dark: #333333;
        }

        body { background-color: var(--bg-dark); color: var(--text-main); font-family: 'Inter', sans-serif; margin: 0; }
        
        /* Header & Stepper */
        header { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 2rem; border-bottom: 1px solid var(--border-dark); }
        .logo-container { display: flex; align-items: center; gap: 12px; }
        .element-box { width: 45px; height: 45px; display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: 'JetBrains Mono', monospace; font-weight: bold; border-radius: 4px; }
        .element-br { border: 2px solid var(--neon-green); color: var(--neon-green); }
        .element-z { border: 2px solid var(--neon-blue); color: var(--text-main); }
        .element-number { font-size: 0.5rem; align-self: flex-start; margin-left: 4px; }
        .element-symbol { font-size: 1.1rem; line-height: 1; }
        .title h1 { margin: 0; font-size: 1.1rem; text-transform: uppercase; letter-spacing: 1px; }
        .title p { margin: 0; font-size: 0.75rem; color: var(--neon-green); font-family: 'JetBrains Mono', monospace; }
        
        .stepper { display: flex; gap: 2rem; color: var(--text-muted); font-size: 0.85rem; }
        .step { display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .step.active { color: var(--text-main); }
        .step-number { width: 22px; height: 22px; border-radius: 50%; border: 1px solid var(--text-muted); display: flex; justify-content: center; align-items: center; font-size: 0.75rem; }
        .step.active .step-number { border-color: var(--neon-green); color: var(--neon-green); }
        
        /* Main Layout */
        .main-wrapper { padding: 2rem; border: 2px solid var(--neon-blue); margin: 2rem; min-height: 65vh; display: flex; justify-content: center; align-items: center; }
        .setup-card { background-color: var(--bg-panel); border: 1px dashed var(--neon-blue); width: 100%; max-width: 500px; padding: 2.5rem; border-radius: 8px; }
        .setup-card h2 { color: var(--text-main); font-size: 1.5rem; margin: 0.5rem 0; }
        .subtitle { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem; line-height: 1.4; }
        .badge-green { color: var(--neon-green); font-size: 0.75rem; font-weight: 700; letter-spacing: 1px; display: flex; align-items: center; gap: 5px; text-transform: uppercase; }
        
        /* Inputs & Buttons */
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.5rem; font-weight: 600; }
        .form-control { width: 100%; padding: 0.8rem; background-color: var(--bg-input); border: 1px solid var(--border-dark); color: var(--text-main); border-radius: 4px; box-sizing: border-box; font-family: 'JetBrains Mono', monospace; transition: border 0.3s; }
        .form-control:focus { outline: none; border-color: var(--neon-blue); }
        
        .toggle-group { display: flex; background-color: var(--bg-input); border-radius: 4px; border: 1px solid var(--border-dark); overflow: hidden; }
        .toggle-btn { flex: 1; padding: 0.8rem; background: none; border: none; color: var(--text-muted); cursor: pointer; font-weight: 600; font-size: 0.8rem; transition: 0.3s; }
        .toggle-btn.active { background-color: var(--neon-green); color: var(--bg-dark); }
        
        .btn-primary { width: 100%; padding: 1rem; background-color: var(--neon-green); color: var(--bg-dark); border: none; border-radius: 4px; font-weight: 700; cursor: pointer; text-transform: uppercase; font-size: 0.9rem; transition: 0.3s; letter-spacing: 1px; }
        .btn-primary:hover { box-shadow: 0 0 15px var(--neon-green-dim); }
        .btn-secondary { background-color: transparent; color: var(--text-muted); border: 1px solid var(--border-dark); }
        .btn-secondary:hover { color: var(--text-main); border-color: var(--text-main); }
        
        /* Dynamic Matrix */
        .matrix-container { display: flex; flex-direction: column; gap: 1rem; overflow-x: auto; padding-bottom: 1rem; }
        .equation-row { display: flex; gap: 0.75rem; align-items: center; white-space: nowrap; }
        .input-small { width: 90px; text-align: right; }
        .equation-label { font-family: 'JetBrains Mono', monospace; color: var(--neon-blue); font-weight: bold; }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
            }

        input[type="number"] {
            -moz-appearance: textfield;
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
        <div class="step active" id="step1-indicator">
            <div class="step-number">1</div> <div><strong>O Laboratório</strong><br><small>Preparação inicial</small></div>
        </div>
        <div class="step" id="step2-indicator">
            <div class="step-number">2</div> <div><strong>A Cozinha</strong><br><small>Entrada das fórmulas</small></div>
        </div>
        <div class="step">
            <div class="step-number">3</div> <div><strong>O Produto</strong><br><small>Solução e resultados</small></div>
        </div>
    </div>
</header>

<form method="POST" action="{{ route('simplex.resolver') }}" id="simplexForm">
    @csrf
    <!-- Input oculto para conectar o toggle visual com o backend -->
    <input type="hidden" name="tipo" id="form_tipo" value="max">

    <div class="main-wrapper">
        
        <!-- STEP 1: SETUP -->
        <div id="step1-card" class="setup-card">
            <div class="badge-green">🧪 INICIALIZAÇÃO DO LABORATÓRIO</div>
            <h2>Preparando o laboratório</h2>
            <p class="subtitle">Defina as dimensões da sua fórmula química antes de iniciar a reação. Walter não começa uma produção sem planejamento.</p>
            
            <div class="form-group">
                <label>Número de variáveis de decisão (Xn)</label>
                <input type="number" id="n" class="form-control" value="2" min="2" max="10">
            </div>
            
            <div class="form-group">
                <label>Número de restrições (Eq)</label>
                <input type="number" id="m" class="form-control" value="3" min="1" max="10">
            </div>
            
            <div class="form-group">
                <label>Objetivo da otimização (Z)</label>
                <div class="toggle-group">
                    <!-- O type="button" impede o envio acidental do form -->
                    <button type="button" class="toggle-btn active" id="btn-max" onclick="setObjective('max')">MAXIMIZAR (MAX Z)</button>
                    <button type="button" class="toggle-btn" id="btn-min" onclick="setObjective('min')">MINIMIZAR (MIN Z)</button>
                </div>
            </div>
            
            <button type="button" class="btn-primary" onclick="prepareEquipment()">⚗️ PREPARAR O LABORATÓRIO</button>
        </div>

        <!-- STEP 2: THE COOK (Gerado Dinamicamente) -->
        <div id="step2-card" class="setup-card" style="display: none; max-width: 850px;">
            <div class="badge-green">🔥 HORA DE COZINHAR</div>
            <h2>Monte sua fórmula</h2>
            <p class="subtitle">Insira os coeficientes da função objetivo e das restrições. Capriche na receita: vamos fazer isso direito.</p>
            
            <div id="campos"></div>
            
            <div style="display: flex; gap: 1rem; margin-top: 2.5rem;">
                <button type="button" class="btn-primary btn-secondary" onclick="abortCook()">INTERROMPER A PRODUÇÃO (VOLTAR)</button>
                <button type="submit" class="btn-primary">LET'S COOK! (RESOLVER)</button>
            </div>
        </div>

    </div>
</form>

<script>
    // Dados da última resolução (guardados na sessão pelo controller). null se não houver.
    const salvo = @json($entrada);

    const nEl = document.getElementById('n');
    const mEl = document.getElementById('m');

    // Toggle Max/Min
    function setObjective(type) {
        document.getElementById('form_tipo').value = type;
        document.getElementById('btn-max').classList.toggle('active', type === 'max');
        document.getElementById('btn-min').classList.toggle('active', type === 'min');
    }

    // Lê o que já está digitado nos campos (para não perder ao voltar e gerar de novo)
    function lerAtual() {
        const d = { c: [], a: [], op: [], b: [] };
        document.querySelectorAll('#campos [name]').forEach(el => {
            let k = el.name.match(/^(c|b|op)\[(\d+)\]$/);
            if (k) { d[k[1]][+k[2]] = el.value; return; }
            k = el.name.match(/^a\[(\d+)\]\[(\d+)\]$/);
            if (k) { (d.a[+k[1]] = d.a[+k[1]] || [])[+k[2]] = el.value; }
        });
        return d;
    }

    // Gera os campos da etapa 2. Sem argumento, preserva o que já está digitado.
    function prepareEquipment(dados) {
        const d = dados || lerAtual();
        const n = Math.min(10, Math.max(2, parseInt(nEl.value) || 2));
        const m = Math.min(10, Math.max(1, parseInt(mEl.value) || 1));
        nEl.value = n;
        mEl.value = m;

        const val = x => (x === undefined || x === null) ? '' : x;
        const sel = (i, op) => ((d.op[i] || '<=') === op ? 'selected' : '');

        let h = '<div class="form-group"><label>Função objetivo (Z)</label><div class="equation-row"><span class="equation-label">Z = </span>';
        for (let j = 0; j < n; j++) {
            h += `<input type="number" step="any" name="c[${j}]" value="${val(d.c[j])}" class="form-control input-small" required placeholder="c${j + 1}">
                  <span class="equation-label">X${j + 1} ${j < n - 1 ? ' + ' : ''}</span>`;
        }
        h += '</div></div><hr style="border-color: var(--border-dark); margin: 2rem 0;">';

        h += '<div class="form-group"><label>Sujeito às restrições</label><div class="matrix-container">';
        for (let i = 0; i < m; i++) {
            const linha = d.a[i] || [];
            h += '<div class="equation-row">';
            for (let j = 0; j < n; j++) {
                h += `<input type="number" step="any" name="a[${i}][${j}]" value="${val(linha[j])}" class="form-control input-small" required placeholder="a${i + 1},${j + 1}">
                      <span class="equation-label">X${j + 1} ${j < n - 1 ? ' + ' : ''}</span>`;
            }
            h += `<select name="op[${i}]" class="form-control" style="width: 80px; margin: 0 10px;">
                    <option value="&lt;=" ${sel(i, '<=')}>&le;</option>
                    <option value="&gt;=" ${sel(i, '>=')}>&ge;</option>
                    <option value="=" ${sel(i, '=')}>=</option>
                  </select>`;
            h += `<input type="number" step="any" name="b[${i}]" value="${val(d.b[i])}" class="form-control input-small" required placeholder="b${i + 1}">`;
            h += '</div>';
        }
        h += '</div></div>';

        document.getElementById('campos').innerHTML = h;

        document.getElementById('step1-card').style.display = 'none';
        document.getElementById('step2-card').style.display = 'block';
        document.getElementById('step1-indicator').classList.remove('active');
        document.getElementById('step2-indicator').classList.add('active');
    }

    function abortCook() {
        document.getElementById('step2-card').style.display = 'none';
        document.getElementById('step1-card').style.display = 'block';
        document.getElementById('step2-indicator').classList.remove('active');
        document.getElementById('step1-indicator').classList.add('active');
    }

    // Ao voltar do resultado: restaura tudo e já abre a etapa 2 preenchida
    if (salvo) {
        nEl.value = salvo.c.length;
        mEl.value = salvo.a.length;
        setObjective(salvo.tipo);
        prepareEquipment({ c: salvo.c, a: salvo.a, op: salvo.op, b: salvo.b });
    }
</script>

</body>
</html>