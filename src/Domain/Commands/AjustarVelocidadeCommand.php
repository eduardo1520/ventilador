<?php 

namespace Src\Domain\Commands;

use Src\Domain\Contracts\Command;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\ValueObjects\Velocidade;
use Src\Domain\ValueObjects\IntensidadeLuz;
use Src\Domain\Enums\TipoComando;

class AjustarVelocidadeCommand implements Command 
{
    private Velocidade $velocidadeAnterior;
    
    public function __construct (
        private Ventilador $ventilador,
        private Dimmer $dimmer,
        private Velocidade $novaVelocidade
    ) {}
    
    public function executar(): void 
    {
        $this->velocidadeAnterior = $this->ventilador->getVelocidade();
        
        if (!$this->ventilador->getStatus()->ehLigado()) {
            $this->ventilador->ligar();
        }
        
        $this->ventilador->setVelocidade($this->novaVelocidade);
        $this->dimmer->ajustarIntensidade(IntensidadeLuz::deVelocidade($this->novaVelocidade));
    }
    
    public function desfazer(): void 
    {
        if (!$this->velocidadeAnterior->ehZero()) {
            $this->ventilador->setVelocidade($this->velocidadeAnterior);
            $this->dimmer->ajustarIntensidade(IntensidadeLuz::deVelocidade($this->velocidadeAnterior));
        } else {
            $this->ventilador->desligar();
        }
    }
    
    public function getDescricao(): string 
    {
        return "Ajustar velocidade para {$this->novaVelocidade}";
    }
    
    public function getTipo(): TipoComando 
    {
        return TipoComando::AJUSTAR_VELOCIDADE;
    }
}