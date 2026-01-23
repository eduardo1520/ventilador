<?php

namespace App\Tests\Feature;

use PHPUnit\Framework\TestCase;
use Src\Application\Services\CentralVentilador;
use Src\Application\Commands\InvocadorComandos;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Infrastructure\Devices\ControleRemoto;
use Src\Infrastructure\Sensors\SensorTemperatura;
use Src\Domain\Enums\ModoOperacao;
use Src\Domain\ValueObjects\Temperatura;

class FluxoModoAlternanteFeatureTest extends TestCase
{
    private CentralVentilador $central;
    private Ventilador $ventilador;
    private Dimmer $dimmer;
    private ControleRemoto $controle;
    private SensorTemperatura $sensor;

    protected function setUp(): void
    {
        $this->ventilador = new Ventilador();
        $this->dimmer = new Dimmer();
        $this->controle = new ControleRemoto();
        $this->sensor = new SensorTemperatura();
        $this->central = new CentralVentilador(new InvocadorComandos());
        $this->central->registrarComponentes($this->ventilador, $this->dimmer, [$this->controle, $this->sensor]);
    }

    public function testMudancaDeModoNoMeioDoFluxo(): void
    {
        // Começa em automático: temperatura alta ajusta para máximo
        $this->central->setModo(ModoOperacao::AUTOMATICO);
        $this->sensor->simularMudancaTemperatura(Temperatura::criar(35.0));
        $this->assertTrue($this->ventilador->getStatus()->ehLigado());
        $this->assertSame(3, $this->ventilador->getVelocidade()->valor());

        // Alterar para manual: novas temperaturas não devem ajustar
        $this->central->setModo(ModoOperacao::MANUAL);
        $this->sensor->simularMudancaTemperatura(Temperatura::criar(18.0));
        $this->assertTrue($this->ventilador->getStatus()->ehLigado());
        $this->assertSame(3, $this->ventilador->getVelocidade()->valor());

        // Voltar para automático: temperatura agradável deve baixar velocidade
        $this->central->setModo(ModoOperacao::AUTOMATICO);
        $this->sensor->simularMudancaTemperatura(Temperatura::criar(24.0));
        $this->assertTrue($this->ventilador->getStatus()->ehLigado());
        $this->assertSame(1, $this->ventilador->getVelocidade()->valor());
    }
}
