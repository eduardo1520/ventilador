<?php 

namespace Src\Domain\Enums;

use Src\Domain\ValueObjects\Temperatura;
use Src\Domain\ValueObjects\Velocidade;

enum FaixaTemperatura: string 
{
    case MUITO_ALTA = '≥ 30°C';
    case MODERADA = '26-29°C';
    case AGRADAVEL = '23-25°C';
    case BAIXA = '< 23°C';
    
    public static function deTemperatura(Temperatura $temp): self {
        return match(true) {
            $temp->ehMuitoAlta() => self::MUITO_ALTA,
            $temp->ehModerada() => self::MODERADA,
            $temp->ehAgradavel() => self::AGRADAVEL,
            default => self::BAIXA
        };
    }
    
    public function velocidadeSugerida(): Velocidade {
        return match($this) {
            self::MUITO_ALTA => Velocidade::maxima(),
            self::MODERADA => Velocidade::media(),
            self::AGRADAVEL => Velocidade::minima(),
            self::BAIXA => Velocidade::desligado()
        };
    }
    
    public function emoji(): string {
        return match($this) {
            self::MUITO_ALTA => '🔥',
            self::MODERADA => '☀️',
            self::AGRADAVEL => '🌤️',
            self::BAIXA => '❄️'
        };
    }
    
    public function descricao(): string {
        return $this->value;
    }
}