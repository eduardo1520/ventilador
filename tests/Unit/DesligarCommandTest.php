<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Src\Domain\Commands\DesligarVentiladorCommand;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\ValueObjects\Velocidade;

class DesligarCommandTest extends TestCase
{
    public function testDesligarComDimmer(): void
    {
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();
        
        // Ligar e ajustar velocidade
        $ventilador->ligar();
        $ventilador->setVelocidade(Velocidade::media());
        $dimmer->ajustarIntensidade(\Src\Domain\ValueObjects\IntensidadeLuz::deVelocidade(Velocidade::media()));
        
        $this->assertTrue($ventilador->getStatus()->ehLigado());
        $this->assertEquals(67, $dimmer->getIntensidade()->porcentagem());
        
        // Desligar com dimmer
        $cmd = new DesligarVentiladorCommand($ventilador, $dimmer);
        $cmd->executar();
        
        $this->assertFalse($ventilador->getStatus()->ehLigado());
        $this->assertEquals(0, $dimmer->getIntensidade()->porcentagem());
        
        // Desfazer restaura estado e dimmer
        $cmd->desfazer();
        $this->assertTrue($ventilador->getStatus()->ehLigado());
        $this->assertEquals(2, $ventilador->getVelocidade()->valor());
        $this->assertEquals(67, $dimmer->getIntensidade()->porcentagem());
    }

    public function testDesligarSemDimmer(): void
    {
        $ventilador = new Ventilador();
        
        $ventilador->ligar();
        $cmd = new DesligarVentiladorCommand($ventilador);
        $cmd->executar();
        
        $this->assertFalse($ventilador->getStatus()->ehLigado());
        
        $cmd->desfazer();
        $this->assertTrue($ventilador->getStatus()->ehLigado());
    }
}
