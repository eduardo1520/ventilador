<?php 

namespace Src\Infrastructure\Devices;

use Src\Domain\Contracts\SistemaVentilador;
use Src\Domain\ValueObjects\Velocidade;

class ControleRemoto 
{
    private ?SistemaVentilador $mediador = null;
    
    public function setMediador(SistemaVentilador $mediador): void 
    {
        $this->mediador = $mediador;
    }
    
    public function pressionarBotaoLigar(): void 
    {
        echo "\n🎮 Controle: Botão LIGAR\n";
        $this->mediador->notificar($this, 'ligar_ventilador');
    }
    
    public function pressionarBotaoDesligar(): void 
    {
        echo "\n🎮 Controle: Botão DESLIGAR\n";
        $this->mediador->notificar($this, 'desligar_ventilador');
    }
    
    public function pressionarBotaoVelocidade(Velocidade $velocidade): void 
    {
        echo "\n🎮 Controle: Velocidade {$velocidade}\n";
        $this->mediador->notificar($this, 'ajustar_velocidade', $velocidade);
    }
}
