<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\ValueObjects\Velocidade;
use Src\Domain\ValueObjects\IntensidadeLuz;
use Src\Domain\Commands\LigarVentiladorCommand;
use Src\Domain\Commands\AjustarVelocidadeCommand;
use Src\Domain\Commands\MacroCommand;
use Src\Domain\Enums\TipoComando;

class MacroCommandTest extends TestCase
{
    public function testExecutarEDesfazerMacro(): void
    {
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();

        $ligar = new LigarVentiladorCommand($ventilador);
        $ajustar = new AjustarVelocidadeCommand($ventilador, $dimmer, Velocidade::media());

        $macro = new MacroCommand([$ligar, $ajustar]);

        $this->assertEquals('Macro com 2 comandos', $macro->getDescricao());
        $this->assertSame(TipoComando::MACRO, $macro->getTipo());

        $macro->executar();

        $this->assertTrue($ventilador->getStatus()->ehLigado());
        $this->assertTrue($ventilador->getVelocidade()->igual(Velocidade::media()));
        $this->assertEquals(67, $dimmer->getIntensidade()->porcentagem());

        $macro->desfazer();

        $this->assertFalse($ventilador->getStatus()->ehLigado());
        $this->assertTrue($ventilador->getVelocidade()->ehZero());
        // Desfazer do AjustarVelocidade desliga o ventilador quando anterior era zero,
        // mas não altera o dimmer; permanece na última intensidade ajustada.
        $this->assertEquals(67, $dimmer->getIntensidade()->porcentagem());
    }
}
