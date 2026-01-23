<?php

namespace App\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Src\Application\DTOs\ModoOperacaoInputDTO;
use Src\Domain\Enums\ModoOperacao;

class ModoOperacaoInputDTOTest extends TestCase
{
    public function testCriarAutomaticoComAcento(): void
    {
        $dto = new ModoOperacaoInputDTO('automático', 'teste');
        $this->assertEquals(ModoOperacao::AUTOMATICO, $dto->toModoOperacao());
    }

    public function testCriarAutomaticoSemAcento(): void
    {
        $dto = ModoOperacaoInputDTO::automatico('origem');
        $this->assertEquals(ModoOperacao::AUTOMATICO, $dto->toModoOperacao());
        $this->assertEquals('origem', $dto->origem);
    }

    public function testCriarManual(): void
    {
        $dto = ModoOperacaoInputDTO::manual('teste');
        $this->assertEquals(ModoOperacao::MANUAL, $dto->toModoOperacao());
    }

    public function testModoInvalido(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Modo inválido: invalido');
        new ModoOperacaoInputDTO('invalido');
    }
}
