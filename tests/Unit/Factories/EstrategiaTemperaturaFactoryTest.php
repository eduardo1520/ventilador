<?php

namespace App\Tests\Unit\Factories;

use PHPUnit\Framework\TestCase;
use Src\Domain\Factories\EstrategiaTemperaturaFactory;
use Src\Domain\ValueObjects\Temperatura;
use Src\Domain\Enums\FaixaTemperatura;

class EstrategiaTemperaturaFactoryTest extends TestCase
{
    public function testFactoryCriaEstrategiaCorreta(): void
    {
        $this->assertSame(
            FaixaTemperatura::MUITO_ALTA,
            EstrategiaTemperaturaFactory::criar(Temperatura::criar(31.0))->getFaixa()
        );
        $this->assertSame(
            FaixaTemperatura::MODERADA,
            EstrategiaTemperaturaFactory::criar(Temperatura::criar(27.0))->getFaixa()
        );
        $this->assertSame(
            FaixaTemperatura::AGRADAVEL,
            EstrategiaTemperaturaFactory::criar(Temperatura::criar(24.0))->getFaixa()
        );
        $this->assertSame(
            FaixaTemperatura::BAIXA,
            EstrategiaTemperaturaFactory::criar(Temperatura::criar(20.0))->getFaixa()
        );
    }
}
