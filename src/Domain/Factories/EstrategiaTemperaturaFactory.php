<?php 

namespace Src\Domain\Factories;

use Src\Domain\Contracts\EstrategiaTemperatura;
use Src\Domain\ValueObjects\Temperatura;
use Src\Domain\Strategies\TemperaturaAltaEstrategia;
use Src\Domain\Strategies\TemperaturaBaixaEstrategia;
use Src\Domain\Strategies\TemperaturaAgradavelEstrategia;
use Src\Domain\Strategies\TemperaturaModeradaEstrategia;

class EstrategiaTemperaturaFactory 
{
    public static function criar(Temperatura $temp): EstrategiaTemperatura 
    {
        return match(true) {
            $temp->ehMuitoAlta() => new TemperaturaAltaEstrategia(),
            $temp->ehModerada() => new TemperaturaModeradaEstrategia(),
            $temp->ehAgradavel() => new TemperaturaAgradavelEstrategia(),
            default => new TemperaturaBaixaEstrategia()
        };
    }
}