<?php 

namespace Src\Domain\Commands;

use Src\Domain\Contracts\VentiladorCommand;
use Src\Domain\ValueObjects\StatusVentilador;
use Src\Domain\Enums\TipoComando;

class LigarVentiladorCommand extends VentiladorCommand 
{
    private StatusVentilador $statusAnterior;
    
    public function executar(): void 
    {
        $this->statusAnterior = $this->ventilador->getStatus();
        $this->ventilador->ligar();
    }
    
    public function desfazer(): void 
    {
        if (!$this->statusAnterior->ehLigado()) {
            $this->ventilador->desligar();
        }
    }
    
    public function getDescricao(): string 
    {
        return "Ligar ventilador";
    }
    
    public function getTipo(): TipoComando 
    {
        return TipoComando::LIGAR;
    }
}