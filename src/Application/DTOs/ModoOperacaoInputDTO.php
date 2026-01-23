<?php

namespace Src\Application\DTOs;

use Src\Domain\Enums\ModoOperacao;

/**
 * DTO para mudança de modo de operação
 */
final readonly class ModoOperacaoInputDTO
{
    public function __construct(
        public string $modo,
        public ?string $origem = null
    ) {
        $this->validar();
    }

    private function validar(): void
    {
        if (!in_array($this->modo, ['automatico', 'manual', 'automático'])) {
            throw new \InvalidArgumentException("Modo inválido: {$this->modo}");
        }
    }

    public function toModoOperacao(): ModoOperacao
    {
        return match($this->modo) {
            'automatico', 'automático' => ModoOperacao::AUTOMATICO,
            'manual' => ModoOperacao::MANUAL
        };
    }

    public static function automatico(?string $origem = null): self
    {
        return new self('automatico', $origem);
    }

    public static function manual(?string $origem = null): self
    {
        return new self('manual', $origem);
    }
}
