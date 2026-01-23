<?php 

namespace Src\Domain\Contracts;

use Src\Domain\Enums\TipoEvento;

interface Observer 
{
    public function atualizar(TipoEvento $evento, array $dados): void;
}
