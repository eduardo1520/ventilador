<?php 

namespace Src\Domain\Commands;

use Src\Domain\Contracts\VentiladorCommand;
use Src\Domain\Entities\Dimmer;
use Src\Domain\ValueObjects\IntensidadeLuz;
use Src\Domain\ValueObjects\StatusVentilador;
use Src\Domain\ValueObjects\Velocidade;
use Src\Domain\Enums\TipoComando;

class DesligarVentiladorCommand extends VentiladorCommand 
{
    private StatusVentilador $statusAnterior;
    private Velocidade $velocidadeAnterior;
    private ?Dimmer $dimmer;
    
    public function __construct(\Src\Domain\Entities\Ventilador $ventilador, ?Dimmer $dimmer = null)
    {
        parent::__construct($ventilador);
        $this->dimmer = $dimmer;
    }
    
    public function executar(): void 
    {
        $this->statusAnterior = $this->ventilador->getStatus();
        $this->velocidadeAnterior = $this->ventilador->getVelocidade();
        $this->ventilador->desligar();
        if ($this->dimmer) {
            $this->dimmer->ajustarIntensidade(IntensidadeLuz::criar(0));
        }
    }
    
    public function desfazer(): void 
    {
        if ($this->statusAnterior->ehLigado()) {
            $this->ventilador->ligar();
            if (!$this->velocidadeAnterior->ehZero()) {
                $this->ventilador->setVelocidade($this->velocidadeAnterior);
                if ($this->dimmer) {
                    $this->dimmer->ajustarIntensidade(IntensidadeLuz::deVelocidade($this->velocidadeAnterior));
                }
            }
        }
    }
    
    public function getDescricao(): string 
    {
        return "Desligar ventilador";
    }
    
    public function getTipo(): TipoComando 
    {
        return TipoComando::DESLIGAR;
    }
}