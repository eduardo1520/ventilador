<?php 

namespace Src\Domain\Commands;

use Src\Domain\Contracts\Command;
use Src\Domain\Enums\TipoComando;

class MacroCommand implements Command 
{
    public function __construct(private array $comandos) {}
    
    public function executar(): void 
    {
        foreach ($this->comandos as $comando) {
            $comando->executar();
        }
    }
    
    public function desfazer(): void 
    {
        foreach (array_reverse($this->comandos) as $comando) {
            $comando->desfazer();
        }
    }
    
    public function getDescricao(): string 
    {
        return "Macro com " . count($this->comandos) . " comandos";
    }
    
    public function getTipo(): TipoComando 
    {
        return TipoComando::MACRO;
    }
}