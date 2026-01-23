<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Src\Domain\ValueObjects\Velocidade;
use Src\Domain\ValueObjects\Temperatura;
use Src\Domain\ValueObjects\IntensidadeLuz;
use Src\Domain\Enums\FaixaTemperatura;

class ValueObjectsTest extends TestCase
{
    public function testVelocidadeComparacao(): void
    {
        $v1 = Velocidade::minima();
        $v2 = Velocidade::minima();
        $v3 = Velocidade::media();
        
        $this->assertTrue($v1->igual($v2));
        $this->assertFalse($v1->igual($v3));
        $this->assertEquals("1", (string)$v1);
    }

    public function testVelocidadeDesligado(): void
    {
        $v = Velocidade::desligado();
        $this->assertTrue($v->ehZero());
        $this->assertEquals(0, $v->valor());
    }

    public function testTemperaturaComparacao(): void
    {
        $t1 = Temperatura::criar(25.0);
        $t2 = Temperatura::criar(25.0);
        $t3 = Temperatura::criar(30.0);
        
        $this->assertTrue($t1->igual($t2));
        $this->assertFalse($t1->igual($t3));
        $this->assertEquals(25.0, $t1->celsius());
        $this->assertEquals("25.0°C", (string)$t1);
    }

    public function testIntensidadeLuzCriacaoEComparacao(): void
    {
        $luz1 = IntensidadeLuz::criar(50);
        $luz2 = IntensidadeLuz::criar(50);
        $luz3 = IntensidadeLuz::criar(75);
        
        $this->assertEquals(50, $luz1->porcentagem());
        $this->assertEquals("50%", (string)$luz1);
        $this->assertTrue($luz1->igual($luz2));
        $this->assertFalse($luz1->igual($luz3));
    }

    public function testIntensidadeLuzDeVelocidade(): void
    {
        $luz0 = IntensidadeLuz::deVelocidade(Velocidade::desligado());
        $luz1 = IntensidadeLuz::deVelocidade(Velocidade::minima());
        $luz2 = IntensidadeLuz::deVelocidade(Velocidade::media());
        $luz3 = IntensidadeLuz::deVelocidade(Velocidade::maxima());
        
        $this->assertEquals(0, $luz0->porcentagem());
        $this->assertEquals(33, $luz1->porcentagem());
        $this->assertEquals(67, $luz2->porcentagem());
        $this->assertEquals(100, $luz3->porcentagem());
    }

    public function testFaixaTemperaturaEmojisEDescricoes(): void
    {
        $baixa = FaixaTemperatura::BAIXA;
        $this->assertEquals("❄️", $baixa->emoji());
        $this->assertEquals("< 23°C", $baixa->descricao());
        
        $agradavel = FaixaTemperatura::AGRADAVEL;
        $this->assertEquals("🌤️", $agradavel->emoji());
        
        $moderada = FaixaTemperatura::MODERADA;
        $this->assertEquals("☀️", $moderada->emoji());
        
        $alta = FaixaTemperatura::MUITO_ALTA;
        $this->assertEquals("🔥", $alta->emoji());
        $this->assertEquals("≥ 30°C", $alta->descricao());
    }
}
