<?php

namespace Src\Application\DTOs;

use Src\Domain\ValueObjects\Temperatura;

/**
 * DTO para entrada de dados de temperatura
 */
final readonly class TemperaturaInputDTO
{
    public function __construct(
        public float $celsius,
        public ?string $fonte = null,
        public ?string $timestamp = null
    ) {
        $this->validar();
    }

    private function validar(): void
    {
        if ($this->celsius < -50 || $this->celsius > 60) {
            throw new \InvalidArgumentException(
                "Temperatura fora da faixa válida (-50°C a 60°C): {$this->celsius}°C"
            );
        }
    }

    public function toTemperatura(): Temperatura
    {
        return Temperatura::criar($this->celsius);
    }

    public function getTimestamp(): string
    {
        return $this->timestamp ?? date('Y-m-d H:i:s');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            celsius: $data['celsius'] ?? throw new \InvalidArgumentException('Campo celsius é obrigatório'),
            fonte: $data['fonte'] ?? null,
            timestamp: $data['timestamp'] ?? null
        );
    }
}
