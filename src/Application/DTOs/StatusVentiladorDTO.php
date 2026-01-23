<?php

namespace Src\Application\DTOs;

/**
 * DTO para representar o status completo do sistema de ventilação
 */
final readonly class StatusVentiladorDTO
{
    public function __construct(
        public string $status,
        public bool $ligado,
        public int $velocidade,
        public string $modo,
        public int $intensidadeLuz,
        public int $totalComandos
    ) {}

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'ligado' => $this->ligado,
            'velocidade' => $this->velocidade,
            'modo' => $this->modo,
            'intensidade_luz' => $this->intensidadeLuz,
            'total_comandos' => $this->totalComandos
        ];
    }

    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_PRETTY_PRINT);
    }
}
