<?php 

namespace Src\Domain\ValueObjects;

class Temperatura 
{
    private function __construct(private float $celsius) {}
    
    public static function criar(float $celsius): self {
        if ($celsius < -50 || $celsius > 60) {
            throw new \InvalidArgumentException("Temperatura fora da faixa válida");
        }
        return new self($celsius);
    }
    
    public function celsius(): float {
        return $this->celsius;
    }
    
    public function ehMuitoAlta(): bool {
        return $this->celsius >= 30;
    }
    
    public function ehModerada(): bool {
        return $this->celsius >= 26 && $this->celsius < 30;
    }
    
    public function ehAgradavel(): bool {
        return $this->celsius >= 23 && $this->celsius < 26;
    }
    
    public function ehBaixa(): bool {
        return $this->celsius < 23;
    }
    
    public function igual(Temperatura $outra): bool {
        return abs($this->celsius - $outra->celsius) < 0.01;
    }
    
    public function __toString(): string {
        return number_format($this->celsius, 1) . "°C";
    }
}