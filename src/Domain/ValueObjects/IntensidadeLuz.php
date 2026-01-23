<?php 

namespace Src\Domain\ValueObjects;

class IntensidadeLuz 
{
    private const MAX = 100;
    
    private function __construct(private int $porcentagem) {
        if ($porcentagem < 0 || $porcentagem > self::MAX) {
            throw new \InvalidArgumentException("Intensidade deve estar entre 0 e 100%");
        }
    }
    
    public static function criar(int $porcentagem): self {
        return new self($porcentagem);
    }
    
    public static function deVelocidade(Velocidade $velocidade): self {
        $porcentagem = round(($velocidade->valor() / 3) * 100);
        return new self($porcentagem);
    }
    
    public function porcentagem(): int {
        return $this->porcentagem;
    }
    
    public function igual(IntensidadeLuz $outra): bool {
        return $this->porcentagem === $outra->porcentagem;
    }
    
    public function __toString(): string {
        return $this->porcentagem . "%";
    }
}