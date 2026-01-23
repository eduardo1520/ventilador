<?php 

namespace Src\Infrastructure\Logging;

use Src\Domain\Contracts\Observer;
use Src\Domain\Enums\TipoEvento;
use Src\Application\DTOs\LogEventoDTO;

class Logger implements Observer 
{
    private array $logs = [];
    
    public function atualizar(TipoEvento $evento, array $dados): void 
    {
        $logDTO = new LogEventoDTO(
            timestamp: date('H:i:s'),
            tipo: $evento->value,
            dados: $dados
        );
        
        $this->logs[] = $logDTO;
        echo "📝 Log: {$logDTO->formatarParaLog()}\n";
    }
    
    public function getLogs(): array 
    {
        return $this->logs;
    }
    
    public function getLogsAsArray(): array
    {
        return array_map(
            fn(LogEventoDTO $log) => $log->toArray(),
            $this->logs
        );
    }
}
