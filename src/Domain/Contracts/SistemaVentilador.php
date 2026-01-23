<?php 

namespace Src\Domain\Contracts;

use Src\Domain\Contracts\Observer;

interface SistemaVentilador 
{
    public function notificar(object $remetente, string $evento, mixed $dados = null): void;
    public function registrarObserver(Observer $observer): void;
}
