<?php

namespace Src\Domain\Entities;

use Src\Domain\ValueObjects\IntensidadeLuz;

class Dimmer 
{
    private IntensidadeLuz $intensidade;
    
    public function __construct() {
        $this->intensidade = IntensidadeLuz::criar(0);
    }
    
    public function ajustarIntensidade(IntensidadeLuz $intensidade): void {
        $this->intensidade = $intensidade;
    }
    
    public function getIntensidade(): IntensidadeLuz {
        return $this->intensidade;
    }
}
