<?php

namespace App\Tests\Feature;

use PHPUnit\Framework\TestCase;
use Src\Application\DTOs\ComandoInputDTO;
use Src\Application\DTOs\TemperaturaInputDTO;
use Src\Application\DTOs\ModoOperacaoInputDTO;
use Src\Application\Services\CentralVentilador;
use Src\Application\Commands\InvocadorComandos;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Infrastructure\Devices\ControleRemoto;
use Src\Infrastructure\Devices\AppCelular;
use Src\Infrastructure\Sensors\SensorTemperatura;

class FuncionalidadesViaDTOFeatureTest extends TestCase
{
    private CentralVentilador $central;
    private Ventilador $ventilador;
    private Dimmer $dimmer;
    private ControleRemoto $controle;
    private AppCelular $app;
    private SensorTemperatura $sensor;

    protected function setUp(): void
    {
        $this->ventilador = new Ventilador();
        $this->dimmer = new Dimmer();
        $this->controle = new ControleRemoto();
        $this->app = new AppCelular();
        $this->sensor = new SensorTemperatura();
        $this->central = new CentralVentilador(new InvocadorComandos());
        $this->central->registrarComponentes($this->ventilador, $this->dimmer, [$this->controle, $this->app, $this->sensor]);
    }

    public function testComandoInputDTOFluxoBasico(): void
    {
        // Ligar via DTO
        $dtoLigar = ComandoInputDTO::ligar('Teste');
        $this->central->notificar($this->controle, 'ligar_ventilador');
        $this->assertTrue($this->ventilador->getStatus()->ehLigado());

        // Ajustar velocidade via DTO (usa VO gerado pelo DTO)
        $dtoVel = ComandoInputDTO::ajustarVelocidade(2, 'Teste');
        $this->central->notificar($this->controle, 'ajustar_velocidade', $dtoVel->getVelocidade());
        $this->assertEquals(2, $this->ventilador->getVelocidade()->valor());
        $this->assertEquals(67, $this->dimmer->getIntensidade()->porcentagem());

        // Desligar via DTO
        $dtoDesligar = ComandoInputDTO::desligar('Teste');
        $this->central->notificar($this->controle, 'desligar_ventilador');
        $this->assertFalse($this->ventilador->getStatus()->ehLigado());
        $this->assertEquals(0, $this->dimmer->getIntensidade()->porcentagem());
    }

    public function testTemperaturaInputDTOEmModoAutomatico(): void
    {
        // Modo automático por DTO
        $modo = ModoOperacaoInputDTO::automatico('Teste');
        $this->central->setModo($modo->toModoOperacao());

        // Temperatura baixa via DTO
        $tempBaixa = new TemperaturaInputDTO(18.0, 'Sensor', '2025-01-01 00:00:00');
        $this->central->notificar($this->sensor, 'temperatura_alterada', $tempBaixa->toTemperatura());
        $this->assertFalse($this->ventilador->getStatus()->ehLigado());

        // Temperatura alta via DTO
        $tempAlta = TemperaturaInputDTO::fromArray(['celsius' => 35.0, 'fonte' => 'Sensor']);
        $this->central->notificar($this->sensor, 'temperatura_alterada', $tempAlta->toTemperatura());
        $this->assertTrue($this->ventilador->getStatus()->ehLigado());
        $this->assertEquals(3, $this->ventilador->getVelocidade()->valor());
        $this->assertEquals(100, $this->dimmer->getIntensidade()->porcentagem());
    }

    public function testModoOperacaoInputDTO(): void
    {
        // Modo manual por DTO deve desabilitar ajuste automático
        $modoManual = ModoOperacaoInputDTO::manual('Teste');
        $this->central->setModo($modoManual->toModoOperacao());

        // Temperatura não ajusta automaticamente
        $temp = new TemperaturaInputDTO(32.0);
        $this->central->notificar($this->sensor, 'temperatura_alterada', $temp->toTemperatura());
        $this->assertFalse($this->ventilador->getStatus()->ehLigado());
    }
}
