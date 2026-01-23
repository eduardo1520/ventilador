<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Src\Infrastructure\Devices\AppCelular;
use Src\Infrastructure\Sensors\SensorTemperatura;
use Src\Application\Services\CentralVentilador;
use Src\Application\Commands\InvocadorComandos;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\ValueObjects\Velocidade;
use Src\Domain\ValueObjects\Temperatura;

class DispositivosTest extends TestCase
{
    public function testAppCelularComandos(): void
    {
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();
        $app = new AppCelular();
        $central = new CentralVentilador(new InvocadorComandos());
        $central->registrarComponentes($ventilador, $dimmer, [$app]);
        
        // Ligar via app
        $app->ligar();
        $this->assertTrue($ventilador->getStatus()->ehLigado());
        
        // Ajustar velocidade via app
        $app->ajustarVelocidade(Velocidade::media());
        $this->assertEquals(2, $ventilador->getVelocidade()->valor());
        
        // Desligar via app
        $app->desligar();
        $this->assertFalse($ventilador->getStatus()->ehLigado());
        
        // Desfazer via app
        $app->desfazer();
        $this->assertTrue($ventilador->getStatus()->ehLigado());
        
        // Refazer via app
        $app->refazer();
        $this->assertFalse($ventilador->getStatus()->ehLigado());
    }

    public function testSensorTemperaturaSimulacao(): void
    {
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();
        $sensor = new SensorTemperatura();
        $central = new CentralVentilador(new InvocadorComandos());
        $central->registrarComponentes($ventilador, $dimmer, [$sensor]);
        
        // Temperatura inicial
        $this->assertEquals(25.0, $sensor->getTemperaturaAtual()->celsius());
        
        // Simular mudança para temperatura alta
        $sensor->simularMudancaTemperatura(Temperatura::criar(35.0));
        $this->assertEquals(35.0, $sensor->getTemperaturaAtual()->celsius());
        $this->assertTrue($ventilador->getStatus()->ehLigado());
        $this->assertEquals(3, $ventilador->getVelocidade()->valor());
        
        // Simular mudança para temperatura baixa
        $sensor->simularMudancaTemperatura(Temperatura::criar(18.0));
        $this->assertEquals(18.0, $sensor->getTemperaturaAtual()->celsius());
        $this->assertFalse($ventilador->getStatus()->ehLigado());
    }
}
