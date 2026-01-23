<?php 

namespace Src\Domain\Enums;

enum ModoOperacao: string 
{
    case AUTOMATICO = 'automático';
    case MANUAL = 'manual';
    
    public function ehAutomatico(): bool {
        return $this === self::AUTOMATICO;
    }
    
    public function emoji(): string {
        return match($this) {
            self::AUTOMATICO => '🤖',
            self::MANUAL => '👤'
        };
    }
}