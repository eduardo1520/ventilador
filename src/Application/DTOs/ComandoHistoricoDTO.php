<?php

namespace Src\Application\DTOs;

/**
 * DTO para representar um comando no histórico
 */
final readonly class ComandoHistoricoDTO
{
    public function __construct(
        public int $numero,
        public string $descricao,
        public string $tipo
    ) {}

    public function toArray(): array
    {
        return [
            'numero' => $this->numero,
            'descricao' => $this->descricao,
            'tipo' => $this->tipo
        ];
    }
}
