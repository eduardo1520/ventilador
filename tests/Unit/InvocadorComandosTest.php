<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Src\Application\Commands\InvocadorComandos;
use Src\Domain\Commands\LigarVentiladorCommand;
use Src\Domain\Commands\AjustarVelocidadeCommand;
use Src\Domain\Commands\DesligarVentiladorCommand;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\ValueObjects\Velocidade;

class InvocadorComandosTest extends TestCase
{
    public function testHistoricoEPosicaoAtual(): void
    {
        $invocador = new InvocadorComandos();
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();
        
        // Início: posição -1, histórico vazio
        $this->assertEquals(-1, $invocador->getPosicaoAtual());
        $this->assertEmpty($invocador->getHistorico());
        
        // Executar comando 1
        $cmd1 = new LigarVentiladorCommand($ventilador);
        $invocador->executar($cmd1);
        $this->assertEquals(0, $invocador->getPosicaoAtual());
        $this->assertCount(1, $invocador->getHistorico());
        
        // Executar comando 2
        $cmd2 = new AjustarVelocidadeCommand($ventilador, $dimmer, Velocidade::media());
        $invocador->executar($cmd2);
        $this->assertEquals(1, $invocador->getPosicaoAtual());
        $this->assertCount(2, $invocador->getHistorico());
        
        // Desfazer: posição volta para 0, histórico mostra apenas 1
        $invocador->desfazer();
        $this->assertEquals(0, $invocador->getPosicaoAtual());
        $this->assertCount(1, $invocador->getHistorico());
        
        // Refazer: posição volta para 1, histórico mostra 2
        $invocador->refazer();
        $this->assertEquals(1, $invocador->getPosicaoAtual());
        $this->assertCount(2, $invocador->getHistorico());
    }

    public function testDesfazerRefazerSemComandos(): void
    {
        $invocador = new InvocadorComandos();
        
        $this->assertFalse($invocador->desfazer());
        $this->assertFalse($invocador->refazer());
    }

    public function testNovoComandoLimpaRefazer(): void
    {
        $invocador = new InvocadorComandos();
        $ventilador = new Ventilador();
        $dimmer = new Dimmer();
        
        $cmd1 = new LigarVentiladorCommand($ventilador);
        $cmd2 = new AjustarVelocidadeCommand($ventilador, $dimmer, Velocidade::media());
        
        $invocador->executar($cmd1);
        $invocador->executar($cmd2);
        $invocador->desfazer(); // posição 0
        
        // Novo comando limpa redo
        $cmd3 = new AjustarVelocidadeCommand($ventilador, $dimmer, Velocidade::maxima());
        $invocador->executar($cmd3);
        
        $historico = $invocador->getHistorico();
        $this->assertCount(2, $historico);
        $this->assertEquals('Ligar ventilador', $historico[0]['descricao']);
        $this->assertEquals('Ajustar velocidade para 3', $historico[1]['descricao']);
    }
}
