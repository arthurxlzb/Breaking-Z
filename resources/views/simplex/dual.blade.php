{{-- Solução dual (quadro tabular). Usa as classes CSS já existentes no resultado.blade.php --}}
@php
    $dd = $resultado['dual'];
    $ff = $dd['formulacao'];
    $simbolo = ['<=' => '≤', '>=' => '≥', '=' => '='];
    $termo = function (array $coefs): string {
        $txt = '';
        foreach ($coefs as $i => $a) {
            if (abs($a) < 1e-12) {
                continue;
            }
            $txt .= $a < 0 ? ($txt === '' ? '−' : ' − ') : ($txt === '' ? '' : ' + ');
            $txt .= (abs(abs($a) - 1) < 1e-12 ? '' : round(abs($a), 4) . '·') . 'y' . ($i + 1);
        }
        return $txt === '' ? '0' : $txt;
    };
@endphp

<div class="setup-card" id="dual-simplex">
    <h2>🔄 SOLUÇÃO DUAL (QUADRO TABULAR)</h2>

    <div class="dashboard-grid">
        <div class="value-panel">
            <h4>📐 FORMULAÇÃO DO DUAL</h4>
            <div style="font-family: 'JetBrains Mono', monospace; font-size: 0.9rem; line-height: 1.9;">
                <div><strong>{{ $ff['tipo'] === 'min' ? 'Minimizar' : 'Maximizar' }} W = {{ $termo($ff['objetivo']) }}</strong></div>
                <div style="color: var(--text-muted);">Sujeito a:</div>
                @foreach ($ff['restricoes'] as $rest)
                    <div>&nbsp;&nbsp;{{ $termo($rest['coefs']) }} {{ $simbolo[$rest['op']] }} {{ round($rest['b'], 4) }}</div>
                @endforeach
                <div style="color: var(--neon-blue);">{{ implode('  ;  ', $ff['sinais']) }}</div>
                @if (count($ff['substituicoes']))
                    <div style="color: var(--text-muted); font-size: 0.8rem;">Substituições nos quadros: {{ implode('  ;  ', $ff['substituicoes']) }}</div>
                @endif
            </div>
        </div>

        <div class="value-panel" style="border-color: var(--neon-blue);">
            <h4>🧪 SOLUÇÃO ÓTIMA DO DUAL</h4>
            @if ($dd['status'] === 'otimo')
                <div class="z-value" style="color: var(--neon-blue);">W = {{ round($dd['w'], 4) }}</div>
                <div class="x-vars">
                    @foreach ($dd['y'] as $i => $v)
                        <div class="var-box">y<sub>{{ $i + 1 }}</sub> = {{ round($v, 4) }}</div>
                    @endforeach
                </div>
                <div style="margin-top: 1rem; font-size: 0.85rem; font-weight: bold; color: {{ $dd['confere'] ? 'var(--neon-green)' : '#ffcc00' }};">
                    {{ $dd['confere'] ? '✔ W = Z: dualidade forte confirmada' : '⚠ W difere de Z (verifique o problema)' }}
                </div>
            @else
                <div style="color: var(--neon-red);">Dual sem solução ótima: {{ $dd['status'] }}.</div>
            @endif
        </div>
    </div>

    <h3>QUADROS SIMPLEX DO DUAL</h3>
    @if ($ff['tipo'] === 'min')
        <p style="color: var(--text-muted); font-size: 0.8rem;">Em minimização, a última linha do quadro mostra −W (o simplex resolve internamente como maximização).</p>
    @endif

    @foreach ($dd['historico'] as $hd)
        <div style="background: var(--bg-panel); border: 1px solid var(--border-dark); border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem;">
            <h3>ITERAÇÃO #{{ $hd['iteracao'] }}
                @if ($hd['entra'])
                    <span style="float: right; font-size: 0.8rem; color: var(--text-muted);">
                        [ ENTRA: <strong style="color: var(--neon-blue);">{{ $hd['entra'] }}</strong> | SAI: <strong style="color: var(--neon-red);">{{ $hd['sai'] }}</strong> ]
                    </span>
                @endif
            </h3>
            <div class="table-responsive">
                <table class="simplex-table">
                    <thead>
                        <tr>
                            <th>Base</th>
                            @foreach ($hd['colunas'] as $colD)
                                <th>{{ $colD }}</th>
                            @endforeach
                            <th>b</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hd['linhas'] as $iD => $linhaD)
                            <tr>
                                <th>{{ $iD < count($hd['base']) ? $hd['base'][$iD] : 'W' }}</th>
                                @foreach ($linhaD as $vD)
                                    <td>{{ $vD }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>
