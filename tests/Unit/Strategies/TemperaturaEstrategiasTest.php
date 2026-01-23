<?php

namespace App\Tests\Unit\Strategies;

use PHPUnit\Framework\TestCase;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\Strategies\TemperaturaAltaEstrategia;
use Src\Domain\Strategies\TemperaturaModeradaEstrategia;
use Src\Domain\Strategies\TemperaturaAgradavelEstrategia;
use Src\Domain\Strategies\TemperaturaBaixaEstrategia;
use Src\Domain\Enums\FaixaTemperatura;
use Src\Domain\ValueObjects\Velocidade;

class TemperaturaEstrategiasTest extends TestCase
{
    public function testEstrategiaMuitoAlta(): void
    {
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();
        $estrategia = new TemperaturaAltaEstrategia();

        $estrategia->executar($ventilador, $dimmer);

        $this->assertSame(FaixaTemperatura::MUITO_ALTA, $estrategia->getFaixa());
        $this->assertTrue($ventilador->getStatus()->ehLigado());
        $this->assertTrue($ventilador->getVelocidade()->igual(Velocidade::maxima()));
        $this->assertEquals(100, $dimmer->getIntensidade()->porcentagem());
    }

    public function testEstrategiaModerada(): void
    {
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();
        $estrategia = new TemperaturaModeradaEstrategia();

        $estrategia->executar($ventilador, $dimmer);

        $this->assertSame(FaixaTemperatura::MODERADA, $estrategia->getFaixa());
        $this->assertTrue($ventilador->getVelocidade()->igual(Velocidade::media()));
        $this->assertEquals(67, $dimmer->getIntensidade()->porcentagem());
    }

    public function testEstrategiaAgradavel(): void
    {
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();
        $estrategia = new TemperaturaAgradavelEstrategia();

        $estrategia->executar($ventilador, $dimmer);

        $this->assertSame(FaixaTemperatura::AGRADAVEL, $estrategia->getFaixa());
        $this->assertTrue($ventilador->getVelocidade()->igual(Velocidade::minima()));
        $this->assertEquals(33, $dimmer->getIntensidade()->porcentagem());
    }

    public function testEstrategiaBaixa(): void
    {
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();
        $estrategia = new TemperaturaBaixaEstrategia();

        // Pré-condição: ligar e ajustar algo para garantir que a estratégia desligue
        $ventilador->ligar();
        $ventilador->setVelocidade(Velocidade::minima());

        $estrategia->executar($ventilador, $dimmer);

        $this->assertSame(FaixaTemperatura::BAIXA, $estrategia->getFaixa());
        $this->assertFalse($ventilador->getStatus()->ehLigado());
        $this->assertTrue($ventilador->getVelocidade()->ehZero());
    }
}
