<?php

namespace Src\Domain\ValueObjects;

enum StatusVentilador: string 
{
    case LIGADO = 'ligado';
    case DESLIGADO = 'desligado';
    
    public function ehLigado(): bool {
        return $this === self::LIGADO;
    }
    
    public function emoji(): string {
        return match($this) {
            self::LIGADO => '🌀',
            self::DESLIGADO => '⭕'
        };
    }
}