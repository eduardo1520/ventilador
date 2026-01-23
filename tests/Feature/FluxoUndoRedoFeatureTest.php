<?php

namespace App\Tests\Feature;

use PHPUnit\Framework\TestCase;
use Src\Application\Services\CentralVentilador;
use Src\Application\Commands\InvocadorComandos;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Infrastructure\Devices\AppCelular;
use Src\Domain\ValueObjects\Velocidade;

class FluxoUndoRedoFeatureTest extends TestCase
{
    private CentralVentilador $central;
    private Ventilador $ventilador;
    private Dimmer $dimmer;
    private AppCelular $app;

    protected function setUp(): void
    {
        $this->ventilador = new Ventilador();
        $this->dimmer = new Dimmer();
        $this->app = new AppCelular();
        $this->central = new CentralVentilador(new InvocadorComandos());
        $this->central->registrarComponentes($this->ventilador, $this->dimmer, [$this->app]);
    }

    public function testFluxoUndoRedoHistorico(): void
    {
        $this->app->ligar();
        $this->app->ajustarVelocidade(Velocidade::media());
        $this->app->ajustarVelocidade(Velocidade::maxima());

        $status = $this->central->obterStatus();
        $this->assertTrue($status->ligado);
        $this->assertSame(3, $status->velocidade);
        $this->assertSame(3, $status->totalComandos);

        $historico = $this->central->obterHistorico();
        $this->assertSame(3, $historico->total);
        $this->assertSame(2, $historico->posicaoAtual);

        // Undo twice: should go back to desligado
        $this->app->desfazer();
        $this->app->desfazer();

        $status = $this->central->obterStatus();
        $this->assertFalse($status->ligado);
        $this->assertSame(0, $status->velocidade);

        $historico = $this->central->obterHistorico();
        $this->assertSame(1, $historico->total); // histórico visível até a posicaoAtual (0)
        $this->assertSame(0, $historico->posicaoAtual); // após 2 undos

        // Redo once: volta para velocidade 2 (média)
        $this->app->refazer();
        $status = $this->central->obterStatus();
        $this->assertTrue($status->ligado);
        $this->assertSame(2, $status->velocidade);

        $historico = $this->central->obterHistorico();
        $this->assertSame(1, $historico->posicaoAtual);
    }
}
