<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Src\Domain\ValueObjects\StatusVentilador;

class StatusVentiladorTest extends TestCase
{
    public function testEhLigadoEEmoji(): void
    {
        $this->assertTrue(StatusVentilador::LIGADO->ehLigado());
        $this->assertFalse(StatusVentilador::DESLIGADO->ehLigado());

        $this->assertSame('🌀', StatusVentilador::LIGADO->emoji());
        $this->assertSame('⭕', StatusVentilador::DESLIGADO->emoji());
    }
}
