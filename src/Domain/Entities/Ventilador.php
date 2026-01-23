<?php

namespace Src\Domain\Entities;

use InvalidArgumentException;
use Src\Domain\ValueObjects\StatusVentilador;
use Src\Domain\ValueObjects\Velocidade;

class Ventilador 
{
    private StatusVentilador $status;
    private Velocidade $velocidade;
    
    public function __construct() 
    {
        $this->status = StatusVentilador::DESLIGADO;
        $this->velocidade = Velocidade::desligado();
    }
    
    public function ligar(): void 
    {
        if (!$this->status->ehLigado()) {
            $this->status = StatusVentilador::LIGADO;
            echo "{$this->status->emoji()} Ventilador: LIGADO\n";
        }
    }
    
    public function desligar(): void 
    {
        if ($this->status->ehLigado()) {
            $this->status = StatusVentilador::DESLIGADO;
            $this->velocidade = Velocidade::desligado();
            echo "{$this->status->emoji()} Ventilador: DESLIGADO\n";
        }
    }
    
    public function setVelocidade(Velocidade $velocidade): void 
    {
        if (!$this->status->ehLigado()) {
            throw new \LogicException("Ventilador precisa estar ligado");
        }
        
        $this->velocidade = $velocidade;
        echo "💨 Ventilador: Velocidade {$velocidade}\n";
    }
    
    public function getStatus(): StatusVentilador 
    {
        return $this->status;
    }
    
    public function getVelocidade(): Velocidade 
    {
        return $this->velocidade;
    }
}
