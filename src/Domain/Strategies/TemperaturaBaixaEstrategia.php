<?php 

namespace Src\Domain\Strategies;

use Src\Domain\Contracts\EstrategiaTemperatura;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\Enums\FaixaTemperatura;

class TemperaturaBaixaEstrategia implements EstrategiaTemperatura 
{
    public function executar(Ventilador $ventilador, Dimmer $dimmer): void 
    {
        echo "   ❄️ Temperatura baixa. Desligando\n";
        $ventilador->desligar();
    }
    
    public function getFaixa(): FaixaTemperatura 
    {
        return FaixaTemperatura::BAIXA;
    }
}