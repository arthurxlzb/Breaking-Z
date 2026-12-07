{{-- Solução gráfica (2 variáveis): região viável, restrições, curvas de nível, ótimo relaxado e inteiro. --}}
@php
    $rel = $resultado['relaxado'];
    $inteiro = $resultado['inteiro'] ?? null;
    $pontos = [
        'relaxado' => $rel['status'] === 'otimo' ? ['x' => $rel['x'], 'z' => $rel['z']] : null,
        'alternativa' => $rel['alternativa'] ?? null,
        'inteiro' => ($inteiro['status'] ?? null) === 'otimo' ? ['x' => $inteiro['x'], 'z' => $inteiro['z']] : null,
    ];
@endphp

@if (count($entrada['c']) === 2)
    <section id="grafico-simplex">
        <h2>Solução gráfica</h2>
        <div id="grafico-svg"></div>
        <div id="grafico-legenda" style="margin-top:8px;font-size:14px"></div>
    </section>

    <script>
    (function () {
        const E = @json($entrada);
        const P = @json($pontos);
        const A = E.a, B = E.b, OP = E.op, c1 = E.c[0], c2 = E.c[1];
        const W = 720, H = 520, M = 56;
        const cores = ['#2563eb', '#db2777', '#059669', '#d97706', '#7c3aed', '#0891b2', '#65a30d', '#dc2626'];
        const fmt = v => String(+Number(v).toFixed(2));

        // limites da janela
        let X = 0, Y = 0;
        A.forEach((r, i) => {
            if (B[i] > 0 && r[0] > 0) X = Math.max(X, B[i] / r[0]);
            if (B[i] > 0 && r[1] > 0) Y = Math.max(Y, B[i] / r[1]);
        });
        [P.relaxado, P.inteiro, P.alternativa].forEach(p => {
            if (p) { X = Math.max(X, p.x[0]); Y = Math.max(Y, p.x[1]); }
        });
        X = (X > 0 ? X : 10) * 1.15;
        Y = (Y > 0 ? Y : 10) * 1.15;

        const sx = x => M + x / X * (W - 2 * M);
        const sy = y => H - M - y / Y * (H - 2 * M);

        function nice(v) {
            const p = Math.pow(10, Math.floor(Math.log10(v)));
            const n = v / p;
            return (n <= 1 ? 1 : n <= 2 ? 2 : n <= 5 ? 5 : 10) * p;
        }

        // recorta o polígono por um semiplano (Sutherland-Hodgman)
        function clip(poly, a, b, op) {
            const f = p => a[0] * p[0] + a[1] * p[1] - b;
            const dentro = p => op === '<=' ? f(p) <= 1e-9 : f(p) >= -1e-9;
            const out = [];
            for (let i = 0; i < poly.length; i++) {
                const p = poly[i], q = poly[(i + 1) % poly.length];
                const ip = dentro(p), iq = dentro(q);
                if (ip) out.push(p);
                if (ip !== iq) {
                    const fp = f(p), fq = f(q), t = fp / (fp - fq);
                    out.push([p[0] + t * (q[0] - p[0]), p[1] + t * (q[1] - p[1])]);
                }
            }
            return out;
        }

        let regiao = [[0, 0], [X, 0], [X, Y], [0, Y]];
        A.forEach((r, i) => {
            if (OP[i] === '=') {
                regiao = clip(clip(regiao, r, B[i], '<='), r, B[i], '>=');
            } else {
                regiao = clip(regiao, r, B[i], OP[i]);
            }
        });

        // extremos da reta a*x + b*y = k dentro da janela
        function segBox(a, b, k) {
            const pts = [];
            if (Math.abs(b) > 1e-12) {
                [0, X].forEach(x => { const y = (k - a * x) / b; if (y >= -1e-9 && y <= Y + 1e-9) pts.push([x, y]); });
            }
            if (Math.abs(a) > 1e-12) {
                [0, Y].forEach(y => { const x = (k - b * y) / a; if (x >= -1e-9 && x <= X + 1e-9) pts.push([x, y]); });
            }
            if (pts.length < 2) return null;
            let best = null, dmax = -1;
            for (let i = 0; i < pts.length; i++) for (let j = i + 1; j < pts.length; j++) {
                const d = Math.hypot(pts[i][0] - pts[j][0], pts[i][1] - pts[j][1]);
                if (d > dmax) { dmax = d; best = [pts[i], pts[j]]; }
            }
            return best;
        }

        const linha = (seg, cor, w, dash) => seg
            ? `<line x1="${sx(seg[0][0])}" y1="${sy(seg[0][1])}" x2="${sx(seg[1][0])}" y2="${sy(seg[1][1])}" stroke="${cor}" stroke-width="${w}"${dash ? ` stroke-dasharray="${dash}"` : ''}/>`
            : '';

        const viavel = (x, y) => A.every((r, i) => {
            const v = r[0] * x + r[1] * y;
            return OP[i] === '<=' ? v <= B[i] + 1e-6 : OP[i] === '>=' ? v >= B[i] - 1e-6 : Math.abs(v - B[i]) <= 1e-6;
        });

        let s = `<svg viewBox="0 0 ${W} ${H}" width="100%" role="img" aria-label="Solução gráfica do problema" style="background:#fff;border:1px solid #ddd;border-radius:8px;max-width:100%">`;

        // grade e eixos
        const stepX = nice(X / 6), stepY = nice(Y / 6);
        for (let x = 0; x <= X + 1e-9; x += stepX) {
            s += `<line x1="${sx(x)}" y1="${sy(0)}" x2="${sx(x)}" y2="${sy(Y)}" stroke="#eee"/>`;
            s += `<text x="${sx(x)}" y="${sy(0) + 16}" font-size="11" text-anchor="middle" fill="#555">${fmt(x)}</text>`;
        }
        for (let y = 0; y <= Y + 1e-9; y += stepY) {
            s += `<line x1="${sx(0)}" y1="${sy(y)}" x2="${sx(X)}" y2="${sy(y)}" stroke="#eee"/>`;
            s += `<text x="${sx(0) - 8}" y="${sy(y) + 4}" font-size="11" text-anchor="end" fill="#555">${fmt(y)}</text>`;
        }
        s += `<line x1="${sx(0)}" y1="${sy(0)}" x2="${sx(X)}" y2="${sy(0)}" stroke="#333" stroke-width="1.5"/>`;
        s += `<line x1="${sx(0)}" y1="${sy(0)}" x2="${sx(0)}" y2="${sy(Y)}" stroke="#333" stroke-width="1.5"/>`;
        s += `<text x="${sx(X) - 4}" y="${sy(0) - 8}" font-size="13" text-anchor="end" fill="#333">x1</text>`;
        s += `<text x="${sx(0) + 8}" y="${sy(Y) + 14}" font-size="13" fill="#333">x2</text>`;

        // região viável
        if (regiao.length >= 2) {
            s += `<polygon points="${regiao.map(p => sx(p[0]) + ',' + sy(p[1])).join(' ')}" fill="rgba(34,197,94,.25)" stroke="#16a34a" stroke-width="3" stroke-linejoin="round"/>`;
        }

        // pontos inteiros viáveis
        if (X <= 60 && Y <= 60) {
            for (let i = 0; i <= Math.floor(X); i++) for (let j = 0; j <= Math.floor(Y); j++) {
                if (viavel(i, j)) s += `<circle cx="${sx(i)}" cy="${sy(j)}" r="2.2" fill="#64748b"/>`;
            }
        }

        // curvas de nível da função objetivo
        const zopt = P.relaxado ? P.relaxado.z : null;
        if (zopt !== null) {
            if (zopt !== 0) {
                [0.5, 0.75, 1.25, 1.5].forEach(f => { s += linha(segBox(c1, c2, f * zopt), '#94a3b8', 1.2, '4 4'); });
            }
            s += linha(segBox(c1, c2, zopt), '#dc2626', 2.5, '8 5');
        }

        // retas das restrições
        let legenda = '';
        A.forEach((r, i) => {
            const cor = cores[i % cores.length];
            const seg = segBox(r[0], r[1], B[i]);
            s += linha(seg, cor, OP[i] === '=' ? 3 : 2);
            if (seg) s += `<text x="${sx(seg[1][0]) + 4}" y="${sy(seg[1][1]) - 4}" font-size="12" font-weight="600" fill="${cor}">R${i + 1}</text>`;
            const op = OP[i] === '<=' ? '≤' : OP[i] === '>=' ? '≥' : '=';
            legenda += `<div><span style="display:inline-block;width:14px;height:3px;background:${cor};vertical-align:middle;margin-right:6px"></span>R${i + 1}: ${fmt(r[0])}·x1 + ${fmt(r[1])}·x2 ${op} ${fmt(B[i])}</div>`;
        });

        // pontos de destaque
        function ponto(p, cor, rotulo, dy) {
            if (!p) return;
            const cx = sx(p.x[0]), cy = sy(p.x[1]);
            s += `<circle cx="${cx}" cy="${cy}" r="6.5" fill="${cor}" stroke="#fff" stroke-width="2"/>`;
            s += `<text x="${cx + 10}" y="${cy + dy}" font-size="12" font-weight="600" fill="${cor}">(${fmt(p.x[0])}; ${fmt(p.x[1])})</text>`;
            legenda += `<div><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:${cor};margin-right:8px"></span>${rotulo}: x1 = ${fmt(p.x[0])}, x2 = ${fmt(p.x[1])}, Z = ${fmt(p.z)}</div>`;
        }
        ponto(P.relaxado, '#dc2626', 'Ótimo (simplex)', -10);
        ponto(P.alternativa, '#d97706', 'Solução múltipla (alternativa)', 16);
        ponto(P.inteiro, '#16a34a', 'Ótimo inteiro', 18);

        s += '</svg>';
        legenda += `<div><span style="display:inline-block;width:14px;height:10px;background:rgba(34,197,94,.35);border:1px solid #16a34a;margin-right:6px"></span>Região viável</div>`;
        legenda += `<div><span style="display:inline-block;width:14px;height:0;border-top:2px dashed #dc2626;margin-right:6px;vertical-align:middle"></span>Curva de nível Z = ótimo (demais tracejadas em cinza)</div>`;
        legenda += `<div><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#64748b;margin-right:8px"></span>Pontos inteiros viáveis</div>`;
        if (regiao.length < 2) legenda += '<div><strong>Região viável vazia.</strong></div>';

        document.getElementById('grafico-svg').innerHTML = s;
        document.getElementById('grafico-legenda').innerHTML = legenda;
    })();
    </script>
@else
    <p>O gráfico só está disponível para problemas com 2 variáveis.</p>
@endif