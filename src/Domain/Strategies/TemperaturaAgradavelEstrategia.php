<?php 

namespace Src\Domain\Strategies;

use Src\Domain\Contracts\EstrategiaTemperatura;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\ValueObjects\Velocidade;
use Src\Domain\ValueObjects\IntensidadeLuz;
use Src\Domain\Enums\FaixaTemperatura;

class TemperaturaAgradavelEstrategia implements EstrategiaTemperatura 
{
    public function executar(Ventilador $ventilador, Dimmer $dimmer): void 
    {
        $velocidade = Velocidade::minima();
        echo "   🌤️ Temperatura agradável. Velocidade baixa\n";
        $ventilador->ligar();
        $ventilador->setVelocidade($velocidade);
        $dimmer->ajustarIntensidade(IntensidadeLuz::deVelocidade($velocidade));
    }
    
    public function getFaixa(): FaixaTemperatura 
    {
        return FaixaTemperatura::AGRADAVEL;
    }
}