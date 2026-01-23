<?php 

namespace Src\Domain\Contracts;

use Src\Domain\Enums\TipoComando;

interface Command {
    public function executar(): void;
    public function desfazer(): void;
    public function getDescricao(): string;
    public function getTipo(): TipoComando;
}
