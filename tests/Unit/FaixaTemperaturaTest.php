<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Src\Domain\Enums\FaixaTemperatura;
use Src\Domain\ValueObjects\Temperatura;
use Src\Domain\ValueObjects\Velocidade;

class FaixaTemperaturaTest extends TestCase
{
    public function testDeTemperaturaMapeamento(): void
    {
        $this->assertSame(FaixaTemperatura::MUITO_ALTA, FaixaTemperatura::deTemperatura(Temperatura::criar(31.0)));
        $this->assertSame(FaixaTemperatura::MODERADA, FaixaTemperatura::deTemperatura(Temperatura::criar(27.0)));
        $this->assertSame(FaixaTemperatura::AGRADAVEL, FaixaTemperatura::deTemperatura(Temperatura::criar(24.0)));
        $this->assertSame(FaixaTemperatura::BAIXA, FaixaTemperatura::deTemperatura(Temperatura::criar(20.0)));
    }

    public function testVelocidadeSugerida(): void
    {
        $this->assertTrue(FaixaTemperatura::MUITO_ALTA->velocidadeSugerida()->igual(Velocidade::maxima()));
        $this->assertTrue(FaixaTemperatura::MODERADA->velocidadeSugerida()->igual(Velocidade::media()));
        $this->assertTrue(FaixaTemperatura::AGRADAVEL->velocidadeSugerida()->igual(Velocidade::minima()));
        $this->assertTrue(FaixaTemperatura::BAIXA->velocidadeSugerida()->igual(Velocidade::desligado()));
    }
}
