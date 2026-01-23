<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\ValueObjects\Velocidade;
use Src\Domain\ValueObjects\IntensidadeLuz;
use Src\Domain\Commands\DesligarVentiladorCommand;

class FuncionalidadesBasicasTest extends TestCase
{
    public function testFluxoBasicoVentiladorEDimmer(): void
    {
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();

        // Estado inicial
        $this->assertFalse($ventilador->getStatus()->ehLigado());
        $this->assertEquals(0, $dimmer->getIntensidade()->porcentagem());

        // Ligar ventilador
        $ventilador->ligar();
        $this->assertTrue($ventilador->getStatus()->ehLigado());

        // Trocar densidade da luz diretamente
        $dimmer->ajustarIntensidade(IntensidadeLuz::criar(40));
        $this->assertEquals(40, $dimmer->getIntensidade()->porcentagem());

        // Ajustar velocidade e refletir na luz
        $ventilador->setVelocidade(Velocidade::media());
        $dimmer->ajustarIntensidade(IntensidadeLuz::deVelocidade(Velocidade::media()));
        $this->assertEquals(2, $ventilador->getVelocidade()->valor());
        $this->assertEquals(67, $dimmer->getIntensidade()->porcentagem());

        // Desligar e zerar luz via comando (comportamento do app)
        $desligar = new DesligarVentiladorCommand($ventilador, $dimmer);
        $desligar->executar();
        $this->assertFalse($ventilador->getStatus()->ehLigado());
        $this->assertEquals(0, $dimmer->getIntensidade()->porcentagem());
    }
}
