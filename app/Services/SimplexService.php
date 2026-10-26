<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Método Simplex na forma tabular (Big M) com restrições <=, >= e =.
 * Também gera: solução inteira por arredondamento, solução inteira ótima
 * (Branch and Bound), detecção de solução múltipla e preços-sombra.
 */
class SimplexService
{
    private const M = 1000000.0;
    private const EPS = 1e-7;
    private const MAX_ITER = 200;

    private ?array $melhor = null;
    private int $nos = 0;

    /**
     * @param float[]   $c    coeficientes da função objetivo
     * @param float[][] $A    matriz de restrições (m x n)
     * @param float[]   $b    lados direitos
     * @param string[]  $ops  '<=', '>=' ou '='
     * @param string    $tipo 'max' ou 'min'
     */
    public function resolver(array $c, array $A, array $b, array $ops, string $tipo = 'max'): array
    {
        $this->validar($c, $A, $b, $ops, $tipo);

        $relaxado = $this->simplex($c, $A, $b, $ops, $tipo, true);
        $resultado = ['relaxado' => $relaxado];

        if ($relaxado['status'] === 'otimo') {
            $resultado['arredondamento'] = $this->arredondar($relaxado['x'], $c, $A, $b, $ops);
            $resultado['inteiro'] = $this->inteiroOtimo($c, $A, $b, $ops, $tipo);
        }

        return $resultado;
    }

    // ------------------------------------------------------------------
    // SIMPLEX TABULAR (BIG M)
    // ------------------------------------------------------------------
    public function simplex(array $c, array $A, array $b, array $ops, string $tipo, bool $trace = false): array
    {
        $n = count($c);
        $m = count($A);
        $flip = array_fill(0, $m, 1);

        // b negativo: multiplica a linha por -1 e inverte o sinal da restrição
        for ($i = 0; $i < $m; $i++) {
            if ($b[$i] < 0) {
                $A[$i] = array_map(fn ($v) => -$v, $A[$i]);
                $b[$i] = -$b[$i];
                $ops[$i] = $ops[$i] === '<=' ? '>=' : ($ops[$i] === '>=' ? '<=' : '=');
                $flip[$i] = -1;
            }
        }

        // nomes e posições das colunas
        $nomes = [];
        for ($j = 0; $j < $n; $j++) {
            $nomes[] = 'x' . ($j + 1);
        }
        $slack = $excesso = $art = $base = [];
        for ($i = 0; $i < $m; $i++) {
            if ($ops[$i] === '<=') {
                $nomes[] = 's' . ($i + 1);
                $slack[$i] = count($nomes) - 1;
                $base[$i] = $slack[$i];
            } elseif ($ops[$i] === '>=') {
                $nomes[] = 'e' . ($i + 1);
                $excesso[$i] = count($nomes) - 1;
                $nomes[] = 'a' . ($i + 1);
                $art[$i] = count($nomes) - 1;
                $base[$i] = $art[$i];
            } else {
                $nomes[] = 'a' . ($i + 1);
                $art[$i] = count($nomes) - 1;
                $base[$i] = $art[$i];
            }
        }
        $N = count($nomes);

        // monta o quadro: linhas 0..m-1 = restrições, linha m = Z
        $T = array_fill(0, $m + 1, array_fill(0, $N + 1, 0.0));
        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $T[$i][$j] = (float) $A[$i][$j];
            }
            if (isset($slack[$i])) {
                $T[$i][$slack[$i]] = 1.0;
            }
            if (isset($excesso[$i])) {
                $T[$i][$excesso[$i]] = -1.0;
            }
            if (isset($art[$i])) {
                $T[$i][$art[$i]] = 1.0;
            }
            $T[$i][$N] = (float) $b[$i];
        }

        // sempre resolve como MAXIMIZAÇÃO (min c.x = max -c.x)
        for ($j = 0; $j < $n; $j++) {
            $cMax = $tipo === 'min' ? -$c[$j] : $c[$j];
            $T[$m][$j] = -$cMax;
        }
        foreach ($art as $k) {
            $T[$m][$k] = self::M;
        }
        // zera a linha Z nas colunas das variáveis artificiais básicas
        foreach ($art as $i => $k) {
            for ($col = 0; $col <= $N; $col++) {
                $T[$m][$col] -= self::M * $T[$i][$col];
            }
        }

        $historico = [];
        $iter = 0;

        while (true) {
            if ($trace) {
                $historico[] = $this->foto($T, $nomes, $base, $m, $iter);
            }

            // variável que entra: coeficiente mais negativo na linha Z
            $col = -1;
            $min = -self::EPS;
            for ($j = 0; $j < $N; $j++) {
                if ($T[$m][$j] < $min) {
                    $min = $T[$m][$j];
                    $col = $j;
                }
            }
            if ($col < 0) {
                break; // ótimo
            }

            $lin = $this->linhaSaida($T, $m, $N, $col);
            if ($lin < 0) {
                return ['status' => 'ilimitado', 'historico' => $historico];
            }
            if ($trace) {
                $ultimo = count($historico) - 1;
                $historico[$ultimo]['entra'] = $nomes[$col];
                $historico[$ultimo]['sai'] = $nomes[$base[$lin]];
            }

            $this->pivotar($T, $lin, $col);
            $base[$lin] = $col;

            if (++$iter > self::MAX_ITER) {
                return ['status' => 'limite_iteracoes', 'historico' => $historico];
            }
        }

        // artificial na base com valor > 0 => inviável
        foreach ($base as $i => $k) {
            if (in_array($k, $art, true) && $T[$i][$N] > 1e-6) {
                return ['status' => 'inviavel', 'historico' => $historico];
            }
        }

        $x = $this->extrairX($T, $base, $n, $N, $m);
        $z = $tipo === 'min' ? -$T[$m][$N] : $T[$m][$N];

        // preços-sombra (variação de Z por unidade de b), lidos da linha Z
        $precos = [];
        for ($i = 0; $i < $m; $i++) {
            if (isset($slack[$i])) {
                $y = $T[$m][$slack[$i]];
            } elseif (isset($excesso[$i])) {
                $y = -$T[$m][$excesso[$i]];
            } else {
                $y = $T[$m][$art[$i]] - self::M;
            }
            $precos[$i] = round(($tipo === 'min' ? -$y : $y) * $flip[$i], 6);
        }

        // solução múltipla: variável não básica (não artificial) com custo reduzido 0
        $multiplas = false;
        $alternativa = null;
        $artificiais = array_values($art);
        for ($j = 0; $j < $N; $j++) {
            if (in_array($j, $base, true) || in_array($j, $artificiais, true)) {
                continue;
            }
            if (abs($T[$m][$j]) < self::EPS) {
                $multiplas = true;
                $lin = $this->linhaSaida($T, $m, $N, $j);
                if ($lin >= 0) {
                    $T2 = $T;
                    $base2 = $base;
                    $this->pivotar($T2, $lin, $j);
                    $base2[$lin] = $j;
                    $x2 = $this->extrairX($T2, $base2, $n, $N, $m);
                    $alternativa = ['x' => $x2, 'z' => $this->objetivo($c, $x2)];
                }
                break;
            }
        }

        return [
            'status' => 'otimo',
            'x' => $x,
            'z' => $this->objetivo($c, $x),
            'historico' => $historico,
            'multiplas' => $multiplas,
            'alternativa' => $alternativa,
            'precos_sombra' => $precos,
        ];
    }

    private function linhaSaida(array $T, int $m, int $N, int $col): int
    {
        $lin = -1;
        $melhor = INF;
        for ($i = 0; $i < $m; $i++) {
            if ($T[$i][$col] > self::EPS) {
                $r = $T[$i][$N] / $T[$i][$col];
                if ($r < $melhor - self::EPS) {
                    $melhor = $r;
                    $lin = $i;
                }
            }
        }
        return $lin;
    }

    private function pivotar(array &$T, int $lin, int $col): void
    {
        $p = $T[$lin][$col];
        foreach ($T[$lin] as $k => $v) {
            $T[$lin][$k] = $v / $p;
        }
        foreach (array_keys($T) as $i) {
            if ($i === $lin) {
                continue;
            }
            $f = $T[$i][$col];
            if (abs($f) < 1e-12) {
                continue;
            }
            foreach ($T[$i] as $k => $v) {
                $T[$i][$k] = $v - $f * $T[$lin][$k];
            }
        }
    }

    private function extrairX(array $T, array $base, int $n, int $N, int $m): array
    {
        $x = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $m; $i++) {
            if ($base[$i] < $n) {
                $x[$base[$i]] = max(0.0, $T[$i][$N]);
            }
        }
        return $x;
    }

    private function foto(array $T, array $nomes, array $base, int $m, int $iter): array
    {
        return [
            'iteracao' => $iter,
            'colunas' => $nomes,
            'base' => array_map(fn ($k) => $nomes[$k], $base),
            'linhas' => array_map(fn ($l) => array_map(fn ($v) => round($v, 4), $l), $T),
            'entra' => null,
            'sai' => null,
        ];
    }

    // ------------------------------------------------------------------
    // SOLUÇÃO INTEIRA POR ARREDONDAMENTO
    // ------------------------------------------------------------------
    public function arredondar(array $x, array $c, array $A, array $b, array $ops): array
    {
        $simples = array_map(fn ($v) => (float) round($v), $x);
        $res = [
            'simples' => [
                'x' => $simples,
                'z' => $this->objetivo($c, $simples),
                'viavel' => $this->viavel($simples, $A, $b, $ops),
            ],
            'melhor' => null,
        ];

        // testa todas as combinações piso/teto e guarda a melhor viável
        $n = count($x);
        if ($n <= 12) {
            $melhor = null;
            for ($mask = 0; $mask < (1 << $n); $mask++) {
                $cand = [];
                for ($j = 0; $j < $n; $j++) {
                    $v = abs($x[$j] - round($x[$j])) < self::EPS ? round($x[$j]) : (($mask >> $j) & 1 ? ceil($x[$j]) : floor($x[$j]));
                    $cand[] = (float) $v;
                }
                if (!$this->viavel($cand, $A, $b, $ops)) {
                    continue;
                }
                $z = $this->objetivo($c, $cand);
                // melhor = depende do tipo; guardamos todos e deixamos o controller/inteiro comparar
                if ($melhor === null || $this->melhorQue($z, $melhor['z'], $c, $x)) {
                    $melhor = ['x' => $cand, 'z' => $z];
                }
            }
            $res['melhor'] = $melhor;
        }
        return $res;
    }

    // ------------------------------------------------------------------
    // SOLUÇÃO INTEIRA ÓTIMA (BRANCH AND BOUND)
    // ------------------------------------------------------------------
    public function inteiroOtimo(array $c, array $A, array $b, array $ops, string $tipo): array
    {
        $this->melhor = null;
        $this->nos = 0;
        $this->ramificar($c, $A, $b, $ops, $tipo, 0);

        if ($this->melhor === null) {
            return ['status' => 'inviavel', 'nos' => $this->nos];
        }
        return ['status' => 'otimo', 'x' => $this->melhor['x'], 'z' => $this->melhor['z'], 'nos' => $this->nos];
    }

    private function ramificar(array $c, array $A, array $b, array $ops, string $tipo, int $prof): void
    {
        if ($this->nos++ > 2000 || $prof > 50) {
            return;
        }
        $r = $this->simplex($c, $A, $b, $ops, $tipo, false);
        if ($r['status'] !== 'otimo') {
            return;
        }
        // poda por limite
        if ($this->melhor !== null) {
            $pior = $tipo === 'max'
                ? $r['z'] <= $this->melhor['z'] + self::EPS
                : $r['z'] >= $this->melhor['z'] - self::EPS;
            if ($pior) {
                return;
            }
        }
        // procura variável fracionária
        $frac = null;
        foreach ($r['x'] as $j => $v) {
            if (abs($v - round($v)) > 1e-6) {
                $frac = $j;
                break;
            }
        }
        if ($frac === null) {
            $x = array_map(fn ($v) => (float) round($v), $r['x']);
            $this->melhor = ['x' => $x, 'z' => $this->objetivo($c, $x)];
            return;
        }

        $linha = array_fill(0, count($c), 0.0);
        $linha[$frac] = 1.0;
        $v = $r['x'][$frac];

        $this->ramificar($c, array_merge($A, [$linha]), array_merge($b, [floor($v)]), array_merge($ops, ['<=']), $tipo, $prof + 1);
        $this->ramificar($c, array_merge($A, [$linha]), array_merge($b, [ceil($v)]), array_merge($ops, ['>=']), $tipo, $prof + 1);
    }

    // ------------------------------------------------------------------
    // AUXILIARES
    // ------------------------------------------------------------------
    private function objetivo(array $c, array $x): float
    {
        $z = 0.0;
        foreach ($c as $j => $cj) {
            $z += $cj * $x[$j];
        }
        return round($z, 6);
    }

    private function viavel(array $x, array $A, array $b, array $ops): bool
    {
        foreach ($x as $v) {
            if ($v < -self::EPS) {
                return false;
            }
        }
        foreach ($A as $i => $linha) {
            $s = 0.0;
            foreach ($linha as $j => $a) {
                $s += $a * $x[$j];
            }
            $ok = match ($ops[$i]) {
                '<=' => $s <= $b[$i] + 1e-6,
                '>=' => $s >= $b[$i] - 1e-6,
                default => abs($s - $b[$i]) <= 1e-6,
            };
            if (!$ok) {
                return false;
            }
        }
        return true;
    }

    /** Usado só no arredondamento: compara z de acordo com o sentido do problema relaxado. */
    private function melhorQue(float $z, float $atual, array $c, array $xRelaxado): bool
    {
        $zRelaxado = $this->objetivo($c, $xRelaxado);
        // o ótimo inteiro nunca é melhor que o relaxado: o mais próximo dele é o melhor
        return abs($z - $zRelaxado) < abs($atual - $zRelaxado);
    }

    private function validar(array $c, array $A, array $b, array $ops, string $tipo): void
    {
        if (!in_array($tipo, ['max', 'min'], true)) {
            throw new InvalidArgumentException('Tipo deve ser max ou min.');
        }
        if (count($c) < 1 || count($A) < 1 || count($A) !== count($b) || count($A) !== count($ops)) {
            throw new InvalidArgumentException('Dimensões inconsistentes.');
        }
        foreach ($A as $linha) {
            if (count($linha) !== count($c)) {
                throw new InvalidArgumentException('Cada restrição deve ter um coeficiente por variável.');
            }
        }
        foreach ($ops as $op) {
            if (!in_array($op, ['<=', '>=', '='], true)) {
                throw new InvalidArgumentException('Operador inválido: ' . $op);
            }
        }
    }
}