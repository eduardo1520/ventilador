<?php 

namespace Src\Infrastructure\Devices;

use Src\Domain\Contracts\SistemaVentilador;
use Src\Domain\ValueObjects\Velocidade;

class AppCelular 
{
    private ?SistemaVentilador $mediador = null;
    
    public function setMediador(SistemaVentilador $mediador): void 
    {
        $this->mediador = $mediador;
    }
    
    public function ligar(): void 
    {
        echo "\n📱 App: LIGAR\n";
        $this->mediador->notificar($this, 'ligar_ventilador');
    }
    
    public function desligar(): void 
    {
        echo "\n📱 App: DESLIGAR\n";
        $this->mediador->notificar($this, 'desligar_ventilador');
    }
    
    public function ajustarVelocidade(Velocidade $velocidade): void 
    {
        echo "\n📱 App: Velocidade {$velocidade}\n";
        $this->mediador->notificar($this, 'ajustar_velocidade', $velocidade);
    }
    
    public function desfazer(): void 
    {
        echo "\n⏪ App: Desfazer\n";
        $this->mediador->notificar($this, 'desfazer');
    }
    
    public function refazer(): void 
    {
        echo "\n⏩ App: Refazer\n";
        $this->mediador->notificar($this, 'refazer');
    }
}
