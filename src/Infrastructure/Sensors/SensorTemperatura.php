<?php 

namespace Src\Infrastructure\Sensors;

use Src\Domain\Contracts\SistemaVentilador;
use Src\Domain\ValueObjects\Temperatura;

class SensorTemperatura 
{
    private ?SistemaVentilador $mediador = null;
    private Temperatura $temperaturaAtual;
    
    public function __construct() 
    {
        $this->temperaturaAtual = Temperatura::criar(25.0);
    }
    
    public function setMediador(SistemaVentilador $mediador): void 
    {
        $this->mediador = $mediador;
    }
    
    public function simularMudancaTemperatura(Temperatura $nova): void 
    {
        echo "\n🌡️ Sensor: {$this->temperaturaAtual} → {$nova}\n";
        $this->temperaturaAtual = $nova;
        $this->mediador->notificar($this, 'temperatura_alterada', $nova);
    }
    
    public function getTemperaturaAtual(): Temperatura 
    {
        return $this->temperaturaAtual;
    }
    
    public function getTemperatura(): Temperatura 
    {
        return $this->temperaturaAtual;
    }
}
