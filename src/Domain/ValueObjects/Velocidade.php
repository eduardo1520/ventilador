<?php 

namespace Src\Domain\ValueObjects;

class Velocidade 
{
    private const MIN = 0;
    private const MAX = 3;
    
    private function __construct(private int $valor) {
        if ($valor < self::MIN || $valor > self::MAX) {
            throw new \InvalidArgumentException(
                "Velocidade deve estar entre " . self::MIN . " e " . self::MAX . ". Valor lido: " . $valor . "."
            );
        }
    }
    
    public static function criar(int $valor): self {
        return new self($valor);
    }
    
    public static function minima(): self {
        return new self(1);
    }
    
    public static function media(): self {
        return new self(2);
    }
    
    public static function maxima(): self {
        return new self(self::MAX);
    }
    
    public static function desligado(): self {
        return new self(0);
    }
    
    public function valor(): int {
        return $this->valor;
    }
    
    public function ehZero(): bool {
        return $this->valor === 0;
    }
    
    public function igual(Velocidade $outra): bool {
        return $this->valor === $outra->valor;
    }
    
    public function __toString(): string {
        return (string) $this->valor;
    }
}