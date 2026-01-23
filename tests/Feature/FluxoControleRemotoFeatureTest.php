<?php

namespace App\Tests\Feature;

use PHPUnit\Framework\TestCase;
use Src\Application\Services\CentralVentilador;
use Src\Application\Commands\InvocadorComandos;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Infrastructure\Devices\ControleRemoto;
use Src\Domain\ValueObjects\Velocidade;

class FluxoControleRemotoFeatureTest extends TestCase
{
    private CentralVentilador $central;
    private Ventilador $ventilador;
    private Dimmer $dimmer;
    private ControleRemoto $controle;

    protected function setUp(): void
    {
        $this->ventilador = new Ventilador();
        $this->dimmer = new Dimmer();
        $this->controle = new ControleRemoto();
        $this->central = new CentralVentilador(new InvocadorComandos());
        $this->central->registrarComponentes($this->ventilador, $this->dimmer, [$this->controle]);
    }

    public function testCicloCompletoControleRemoto(): void
    {
        // Ligar e verificar status inicial ligado
        $this->controle->pressionarBotaoLigar();
        $this->assertTrue($this->ventilador->getStatus()->ehLigado());
        $this->assertSame(0, $this->ventilador->getVelocidade()->valor());

        // Ajustar velocidade para 2 e validar dimmer
        $this->controle->pressionarBotaoVelocidade(Velocidade::media());
        $this->assertSame(2, $this->ventilador->getVelocidade()->valor());
        $this->assertSame(67, $this->dimmer->getIntensidade()->porcentagem());

        // Desligar e validar reset
        $this->controle->pressionarBotaoDesligar();
        $this->assertFalse($this->ventilador->getStatus()->ehLigado());
        $this->assertSame(0, $this->ventilador->getVelocidade()->valor());
        $this->assertSame(0, $this->dimmer->getIntensidade()->porcentagem());
    }
}
