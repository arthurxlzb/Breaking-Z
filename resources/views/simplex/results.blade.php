{{-- Tela provisória (Arthur). O Leandro estiliza e adiciona o gráfico. --}}
@php $r = $resultado['relaxado']; @endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Breaking Z – Resultado</title></head>
<body>
<h1>Resultado</h1>
<p>Status: <strong>{{ $r['status'] }}</strong></p>

<h2>Quadros Simplex (forma tabular)</h2>
@foreach ($r['historico'] as $h)
    <h3>Iteração {{ $h['iteracao'] }} @if ($h['entra']) — entra {{ $h['entra'] }}, sai {{ $h['sai'] }} @endif</h3>
    <table border="1" cellpadding="4">
        <tr><th>Base</th>@foreach ($h['colunas'] as $col)<th>{{ $col }}</th>@endforeach<th>b</th></tr>
        @foreach ($h['linhas'] as $i => $linha)
            <tr>
                <th>{{ $i < count($h['base']) ? $h['base'][$i] : 'Z' }}</th>
                @foreach ($linha as $v)<td>{{ $v }}</td>@endforeach
            </tr>
        @endforeach
    </table>
@endforeach

@if ($r['status'] === 'otimo')
    <h2>Solução ótima (relaxada)</h2>
    <p>@foreach ($r['x'] as $j => $v) x{{ $j + 1 }} = {{ round($v, 4) }} @endforeach | Z = {{ round($r['z'], 4) }}</p>

    @if ($r['multiplas'])
        <p><strong>Solução múltipla detectada.</strong></p>
        @if ($r['alternativa'])
            <p>Outra solução ótima: @foreach ($r['alternativa']['x'] as $j => $v) x{{ $j + 1 }} = {{ round($v, 4) }} @endforeach | Z = {{ round($r['alternativa']['z'], 4) }}</p>
        @endif
    @endif

    <h2>Preços-sombra</h2>
    <p>@foreach ($r['precos_sombra'] as $i => $y) Restrição {{ $i + 1 }}: {{ $y }} &nbsp; @endforeach</p>

    <h2>Solução inteira por arredondamento</h2>
    @php $s = $resultado['arredondamento']['simples']; $mb = $resultado['arredondamento']['melhor']; @endphp
    <p>Arredondamento simples: @foreach ($s['x'] as $j => $v) x{{ $j + 1 }} = {{ $v }} @endforeach | Z = {{ $s['z'] }} | {{ $s['viavel'] ? 'viável' : 'INVIÁVEL' }}</p>
    @if ($mb)
        <p>Melhor arredondamento viável (piso/teto): @foreach ($mb['x'] as $j => $v) x{{ $j + 1 }} = {{ $v }} @endforeach | Z = {{ $mb['z'] }}</p>
    @endif

    <h2>Solução inteira ótima (Branch and Bound)</h2>
    @php $in = $resultado['inteiro']; @endphp
    @if ($in['status'] === 'otimo')
        <p>@foreach ($in['x'] as $j => $v) x{{ $j + 1 }} = {{ $v }} @endforeach | Z = {{ $in['z'] }} ({{ $in['nos'] }} nós)</p>
    @else
        <p>Sem solução inteira viável.</p>
    @endif
@endif

<p><a href="{{ route('simplex.index') }}">Novo problema</a></p>
</body>
</html>