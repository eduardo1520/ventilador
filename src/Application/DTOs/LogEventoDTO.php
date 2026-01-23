<?php

namespace Src\Application\DTOs;

/**
 * DTO para representar um evento de log
 */
final readonly class LogEventoDTO
{
    public function __construct(
        public string $timestamp,
        public string $tipo,
        public array $dados,
        public string $nivel = 'info'
    ) {}

    public function toArray(): array
    {
        return [
            'timestamp' => $this->timestamp,
            'tipo' => $this->tipo,
            'dados' => $this->dados,
            'nivel' => $this->nivel
        ];
    }

    public function toJson(): string
    {
        return json_encode($this->toArray());
    }

    public function formatarParaLog(): string
    {
        return "[{$this->timestamp}] {$this->tipo}: " . json_encode($this->dados);
    }
}
