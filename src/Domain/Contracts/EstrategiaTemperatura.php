<?php 

namespace Src\Domain\Contracts;

use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\Enums\FaixaTemperatura;

interface EstrategiaTemperatura 
{
    public function executar(Ventilador $ventilador, Dimmer $dimmer): void;
    public function getFaixa(): FaixaTemperatura;
}
