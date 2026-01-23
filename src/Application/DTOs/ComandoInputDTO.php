<?php

namespace Src\Application\DTOs;

use Src\Domain\ValueObjects\Velocidade;

/**
 * DTO para entrada de comandos do usuário
 */
final readonly class ComandoInputDTO
{
    public function __construct(
        public string $tipo,
        public ?int $velocidade = null,
        public ?string $origem = null
    ) {
        $this->validar();
    }

    private function validar(): void
    {
        $tiposValidos = ['ligar', 'desligar', 'ajustar_velocidade', 'desfazer', 'refazer'];
        
        if (!in_array($this->tipo, $tiposValidos)) {
            throw new \InvalidArgumentException("Tipo de comando inválido: {$this->tipo}");
        }

        if ($this->tipo === 'ajustar_velocidade' && $this->velocidade === null) {
            throw new \InvalidArgumentException("Velocidade é obrigatória para comando de ajuste");
        }

        if ($this->velocidade !== null && ($this->velocidade < 0 || $this->velocidade > 3)) {
            throw new \InvalidArgumentException("Velocidade deve estar entre 0 e 3");
        }
    }

    public function getVelocidade(): ?Velocidade
    {
        return $this->velocidade !== null ? Velocidade::criar($this->velocidade) : null;
    }

    public static function ligar(?string $origem = null): self
    {
        return new self('ligar', null, $origem);
    }

    public static function desligar(?string $origem = null): self
    {
        return new self('desligar', null, $origem);
    }

    public static function ajustarVelocidade(int $velocidade, ?string $origem = null): self
    {
        return new self('ajustar_velocidade', $velocidade, $origem);
    }
}
