<?php 

namespace Src\Domain\Contracts;

use Src\Domain\Entities\Ventilador;
use Src\Domain\Contracts\Command;

abstract class VentiladorCommand implements Command 
{
    protected Ventilador $ventilador;
    
    public function __construct(Ventilador $ventilador) 
    {
        $this->ventilador = $ventilador;
    }
}
