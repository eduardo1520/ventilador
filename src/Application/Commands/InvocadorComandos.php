<?php 

namespace Src\Application\Commands;

use Src\Domain\Contracts\Command;

class InvocadorComandos 
{
    private array $historico = [];
    private int $posicaoAtual = -1;
    private const LIMITE_HISTORICO = 50;
    
    public function executar(Command $comando): void 
    {
        $this->historico = array_slice($this->historico, 0, $this->posicaoAtual + 1);
        
        $comando->executar();
        
        $this->historico[] = $comando;
        $this->posicaoAtual++;
        
        if (count($this->historico) > self::LIMITE_HISTORICO) {
            array_shift($this->historico);
            $this->posicaoAtual--;
        }
    }
    
    public function desfazer(): bool 
    {
        if ($this->posicaoAtual >= 0) {
            $comando = $this->historico[$this->posicaoAtual];
            echo "⏪ Desfazendo: {$comando->getDescricao()}\n";
            $comando->desfazer();
            $this->posicaoAtual--;
            return true;
        }
        
        echo "⚠ Nada para desfazer\n";
        return false;
    }
    
    public function refazer(): bool 
    {
        if ($this->posicaoAtual < count($this->historico) - 1) {
            $this->posicaoAtual++;
            $comando = $this->historico[$this->posicaoAtual];
            echo "⏩ Refazendo: {$comando->getDescricao()}\n";
            $comando->executar();
            return true;
        }
        
        echo "⚠ Nada para refazer\n";
        return false;
    }
    
    public function getHistorico(): array 
    {
        return array_map(
            fn($cmd) => [
                'descricao' => $cmd->getDescricao(),
                'tipo' => $cmd->getTipo()->value
            ],
            array_slice($this->historico, 0, $this->posicaoAtual + 1)
        );
    }
    
    public function getPosicaoAtual(): int
    {
        return $this->posicaoAtual;
    }
}
