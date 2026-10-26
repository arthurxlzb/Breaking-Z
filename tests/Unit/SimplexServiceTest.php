<?php

namespace Tests\Unit;

use App\Services\SimplexService;
use PHPUnit\Framework\TestCase;

class SimplexServiceTest extends TestCase
{
    /** Problema radioterápico (Hillier): min 0,4x1 + 0,5x2 */
    public function test_radioterapia(): void
    {
        $s = new SimplexService();
        $r = $s->resolver(
            [0.4, 0.5],
            [[0.3, 0.1], [0.5, 0.5], [0.6, 0.4]],
            [2.7, 6, 6],
            ['<=', '=', '>='],
            'min'
        );

        $this->assertSame('otimo', $r['relaxado']['status']);
        $this->assertEqualsWithDelta(7.5, $r['relaxado']['x'][0], 1e-4);
        $this->assertEqualsWithDelta(4.5, $r['relaxado']['x'][1], 1e-4);
        $this->assertEqualsWithDelta(5.25, $r['relaxado']['z'], 1e-4);

        // inteiro ótimo esperado: x1=7, x2=5, Z=5,3
        $this->assertEqualsWithDelta(7, $r['inteiro']['x'][0], 1e-6);
        $this->assertEqualsWithDelta(5, $r['inteiro']['x'][1], 1e-6);
        $this->assertEqualsWithDelta(5.3, $r['inteiro']['z'], 1e-6);
    }

    public function test_maximizacao_simples(): void
    {
        $s = new SimplexService();
        $r = $s->resolver([3, 5], [[1, 0], [0, 2], [3, 2]], [4, 12, 18], ['<=', '<=', '<='], 'max');

        $this->assertEqualsWithDelta(2, $r['relaxado']['x'][0], 1e-4);
        $this->assertEqualsWithDelta(6, $r['relaxado']['x'][1], 1e-4);
        $this->assertEqualsWithDelta(36, $r['relaxado']['z'], 1e-4);
    }
}