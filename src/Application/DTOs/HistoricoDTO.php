<?php

namespace Src\Application\DTOs;

/**
 * DTO para representar o histórico de comandos
 */
final readonly class HistoricoDTO
{
    /**
     * @param array<ComandoHistoricoDTO> $comandos
     */
    public function __construct(
        public array $comandos,
        public int $posicaoAtual,
        public int $total
    ) {}

    public function toArray(): array
    {
        return [
            'comandos' => array_map(fn($cmd) => $cmd->toArray(), $this->comandos),
            'posicao_atual' => $this->posicaoAtual,
            'total' => $this->total,
            'pode_desfazer' => $this->posicaoAtual >= 0,
            'pode_refazer' => $this->posicaoAtual < $this->total - 1
        ];
    }

    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_PRETTY_PRINT);
    }
}
