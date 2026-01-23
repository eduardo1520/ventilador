<?php

namespace App\Tests\Integration;

use PHPUnit\Framework\TestCase;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\ValueObjects\Velocidade;
use Src\Domain\ValueObjects\Temperatura;
use Src\Domain\Enums\ModoOperacao;
use Src\Infrastructure\Devices\ControleRemoto;
use Src\Infrastructure\Devices\AppCelular;
use Src\Infrastructure\Sensors\SensorTemperatura;
use Src\Infrastructure\Logging\Logger;
use Src\Application\Services\CentralVentilador;
use Src\Application\Commands\InvocadorComandos;
use Src\Application\DTOs\ComandoInputDTO;
use Src\Application\DTOs\TemperaturaInputDTO;
use Src\Application\DTOs\ModoOperacaoInputDTO;

/**
 * Teste de Integração Completo
 * 
 * Este teste valida o funcionamento de todo o sistema integrado:
 * - Todos os Design Patterns (Command, Strategy, Factory, Observer, Mediator)
 * - Value Objects (Velocidade, Temperatura)
 * - DTOs (Input e Output)
 * - Dependency Injection
 * - Histórico com Undo/Redo
 * - Modo Automático vs Manual
 * - Sistema de Logging
 */
class SistemaVentiladorIntegrationTest extends TestCase
{
    private Ventilador $ventilador;
    private Dimmer $dimmer;
    private ControleRemoto $controleRemoto;
    private AppCelular $appCelular;
    private SensorTemperatura $sensorTemp;
    private Logger $logger;
    private InvocadorComandos $invocador;
    private CentralVentilador $central;

    protected function setUp(): void
    {
        // Inicializar todos os componentes
        $this->ventilador = new Ventilador();
        $this->dimmer = new Dimmer();
        $this->controleRemoto = new ControleRemoto();
        $this->appCelular = new AppCelular();
        $this->sensorTemp = new SensorTemperatura();
        $this->logger = new Logger();
        $this->invocador = new InvocadorComandos();
        
        // Montar o sistema com Dependency Injection
        $this->central = new CentralVentilador($this->invocador);
        $this->central->registrarComponentes(
            $this->ventilador,
            $this->dimmer,
            [$this->controleRemoto, $this->appCelular, $this->sensorTemp]
        );
        $this->central->registrarObserver($this->logger);
    }

    public function testCicloCompletoDeOperacaoComControleRemoto(): void
    {
        // ARRANGE: Sistema inicialmente desligado
        $this->assertFalse($this->ventilador->getStatus()->ehLigado());
        $this->assertEquals(0, $this->ventilador->getVelocidade()->valor());

        // ACT: Ligar ventilador via controle remoto
        $this->controleRemoto->pressionarBotaoLigar();
        
        // ASSERT: Ventilador deve estar ligado
        $this->assertTrue($this->ventilador->getStatus()->ehLigado());
        
        // ACT: Ajustar velocidade
        $this->controleRemoto->pressionarBotaoVelocidade(Velocidade::media());
        
        // ASSERT: Velocidade ajustada
        $this->assertEquals(2, $this->ventilador->getVelocidade()->valor());
        
        // ASSERT: Dimmer ajustou intensidade da luz proporcionalmente
        $this->assertEquals(67, $this->dimmer->getIntensidade()->porcentagem());
        
        // ACT: Desligar
        $this->controleRemoto->pressionarBotaoDesligar();
        
        // ASSERT: Sistema desligado
        $this->assertFalse($this->ventilador->getStatus()->ehLigado());
        $this->assertEquals(0, $this->dimmer->getIntensidade()->porcentagem());
    }

    public function testModoAutomaticoComSensorDeTemperatura(): void
    {
        // ARRANGE: Modo automático (padrão)
        $this->assertEquals(ModoOperacao::AUTOMATICO, $this->central->getModo());
        
        // ACT: Temperatura baixa
        $this->sensorTemp->simularMudancaTemperatura(Temperatura::criar(18.0));
        
        // ASSERT: Sistema deve desligar (Strategy Pattern)
        $this->assertFalse($this->ventilador->getStatus()->ehLigado());
        
        // ACT: Temperatura agradável
        $this->sensorTemp->simularMudancaTemperatura(Temperatura::criar(24.0));
        
        // ASSERT: Velocidade mínima
        $this->assertTrue($this->ventilador->getStatus()->ehLigado());
        $this->assertEquals(1, $this->ventilador->getVelocidade()->valor());
        
        // ACT: Temperatura moderada
        $this->sensorTemp->simularMudancaTemperatura(Temperatura::criar(27.0));
        
        // ASSERT: Velocidade média
        $this->assertEquals(2, $this->ventilador->getVelocidade()->valor());
        
        // ACT: Temperatura alta
        $this->sensorTemp->simularMudancaTemperatura(Temperatura::criar(35.0));
        
        // ASSERT: Velocidade máxima
        $this->assertEquals(3, $this->ventilador->getVelocidade()->valor());
    }

    public function testModoManualDesabilitaAjusteAutomatico(): void
    {
        // ARRANGE: Ligar ventilador
        $this->controleRemoto->pressionarBotaoLigar();
        $this->controleRemoto->pressionarBotaoVelocidade(Velocidade::minima());
        
        // ACT: Mudar para modo manual
        $this->central->setModo(ModoOperacao::MANUAL);
        
        // ACT: Temperatura alta deveria aumentar velocidade, mas modo é manual
        $this->sensorTemp->simularMudancaTemperatura(Temperatura::criar(40.0));
        
        // ASSERT: Velocidade não muda no modo manual
        $this->assertEquals(1, $this->ventilador->getVelocidade()->valor());
        
        // ACT: Usuário ajusta manualmente
        $this->appCelular->ajustarVelocidade(Velocidade::maxima());
        
        // ASSERT: Ajuste manual funciona
        $this->assertEquals(3, $this->ventilador->getVelocidade()->valor());
    }

    public function testHistoricoComUndoRedo(): void
    {
        // ACT: Executar sequência de comandos
        $this->controleRemoto->pressionarBotaoLigar();
        $this->appCelular->ajustarVelocidade(Velocidade::media());
        $this->appCelular->ajustarVelocidade(Velocidade::maxima());
        
        // ASSERT: Estado atual
        $this->assertEquals(3, $this->ventilador->getVelocidade()->valor());
        
        // ASSERT: Histórico contém todos comandos
        $historico = $this->central->obterHistorico();
        $this->assertEquals(3, $historico->total);
        $histArray = $historico->toArray();
        $this->assertTrue($histArray['pode_desfazer']);
        $this->assertFalse($histArray['pode_refazer']);
        
        // ACT: Desfazer último comando
        $this->appCelular->desfazer();
        
        // ASSERT: Volta ao comando anterior
        $this->assertEquals(2, $this->ventilador->getVelocidade()->valor());
        
        // ACT: Desfazer mais um
        $this->appCelular->desfazer();
        
        // ASSERT: Volta ao estado inicial (ligado, sem velocidade ajustada)
        $this->assertEquals(0, $this->ventilador->getVelocidade()->valor());
        
        // ACT: Refazer
        $this->appCelular->refazer();
        
        // ASSERT: Avança para velocidade média novamente
        $this->assertEquals(2, $this->ventilador->getVelocidade()->valor());
    }

    public function testDTOsDeEntradaComValidacao(): void
    {
        // ARRANGE & ACT: Criar DTO de comando válido
        $comandoDTO = ComandoInputDTO::ajustarVelocidade(2, 'APITeste');
        
        // ASSERT: DTO válido
        $this->assertEquals('ajustar_velocidade', $comandoDTO->tipo);
        $this->assertEquals(2, $comandoDTO->velocidade);
        $this->assertInstanceOf(Velocidade::class, $comandoDTO->getVelocidade());
        
        // ACT & ASSERT: DTO com velocidade inválida lança exceção
        $this->expectException(\InvalidArgumentException::class);
        ComandoInputDTO::ajustarVelocidade(5, 'APITeste');
    }

    public function testDTOsDeEntradaTemperatura(): void
    {
        // ACT: Criar DTO de temperatura
        $tempDTO = new TemperaturaInputDTO(
            celsius: 28.5,
            fonte: 'SensorTest',
            timestamp: '2026-01-23 10:00:00'
        );
        
        // ASSERT: Conversão para Value Object
        $temperatura = $tempDTO->toTemperatura();
        $this->assertInstanceOf(Temperatura::class, $temperatura);
        $this->assertEquals(28.5, $temperatura->celsius());
        
        // ACT & ASSERT: Temperatura fora do range
        $this->expectException(\InvalidArgumentException::class);
        new TemperaturaInputDTO(celsius: 100.0);
    }

    public function testDTOsDeSaidaStatusCompleto(): void
    {
        // ARRANGE: Configurar estado do sistema
        $this->controleRemoto->pressionarBotaoLigar();
        $this->appCelular->ajustarVelocidade(Velocidade::media());
        $this->central->setModo(ModoOperacao::MANUAL);
        
        // ACT: Obter status via DTO
        $statusDTO = $this->central->obterStatus();
        
        // ASSERT: DTO contém todas informações
        $this->assertEquals('ligado', $statusDTO->status);
        $this->assertTrue($statusDTO->ligado);
        $this->assertEquals(2, $statusDTO->velocidade);
        $this->assertEquals('manual', $statusDTO->modo);
        $this->assertEquals(67, $statusDTO->intensidadeLuz);
        $this->assertGreaterThan(0, $statusDTO->totalComandos);
        
        // ASSERT: Conversão para JSON
        $json = $statusDTO->toJson();
        $this->assertJson($json);
        $decoded = json_decode($json, true);
        $this->assertEquals('ligado', $decoded['status']);
        $this->assertTrue($decoded['ligado']);
    }

    public function testDTOsDeSaidaHistoricoCompleto(): void
    {
        // ARRANGE: Executar comandos
        $this->controleRemoto->pressionarBotaoLigar();
        $this->appCelular->ajustarVelocidade(Velocidade::minima());
        $this->appCelular->ajustarVelocidade(Velocidade::media());
        
        // ACT: Obter histórico via DTO
        $historicoDTO = $this->central->obterHistorico();
        
        // ASSERT: DTO estruturado corretamente
        $this->assertEquals(3, $historicoDTO->total);
        $this->assertCount(3, $historicoDTO->comandos);
        $histArray2 = $historicoDTO->toArray();
        $this->assertTrue($histArray2['pode_desfazer']);
        $this->assertFalse($histArray2['pode_refazer']);
        
        // ASSERT: Cada comando tem estrutura correta
        $primeiroComando = $historicoDTO->comandos[0];
        $this->assertEquals('Ligar ventilador', $primeiroComando->descricao);
        $this->assertEquals('ligar', $primeiroComando->tipo);
        
        // ASSERT: Conversão para array
        $array = $historicoDTO->toArray();
        $this->assertIsArray($array);
        $this->assertArrayHasKey('comandos', $array);
        $this->assertArrayHasKey('pode_desfazer', $array);
        $this->assertArrayHasKey('pode_refazer', $array);
    }

    public function testSistemaDeLogsObserver(): void
    {
        // ARRANGE: Limpar logs anteriores (do setUp)
        $logsIniciais = count($this->logger->getLogs());
        
        // ACT: Executar ações que geram logs
        $this->controleRemoto->pressionarBotaoLigar();
        $this->appCelular->ajustarVelocidade(Velocidade::maxima());
        $this->central->setModo(ModoOperacao::MANUAL);
        
        // ASSERT: Logs foram registrados (Observer Pattern)
        $todosLogs = $this->logger->getLogs();
        $this->assertGreaterThan($logsIniciais, count($todosLogs));
        
        // ASSERT: Estrutura dos logs
        $logsArray = $this->logger->getLogsAsArray();
        $ultimoLog = end($logsArray);
        $this->assertArrayHasKey('timestamp', $ultimoLog);
        $this->assertArrayHasKey('tipo', $ultimoLog);
        $this->assertArrayHasKey('dados', $ultimoLog);
        $this->assertArrayHasKey('nivel', $ultimoLog);
    }

    public function testIntegracaoCompletaSimulandoAPI(): void
    {
        // Simular requisição POST /api/comandos
        $requestComando = ['tipo' => 'ajustar_velocidade', 'velocidade' => 3, 'origem' => 'MobileApp'];
        $comandoDTO = new ComandoInputDTO(
            tipo: $requestComando['tipo'],
            velocidade: $requestComando['velocidade'],
            origem: $requestComando['origem']
        );
        
        // Processar comando via sistema
        $velocidade = $comandoDTO->getVelocidade();
        $this->appCelular->ajustarVelocidade($velocidade);
        
        // Simular requisição POST /api/temperatura
        $requestTemp = ['celsius' => 32.0, 'fonte' => 'SensorExterno'];
        $tempDTO = TemperaturaInputDTO::fromArray($requestTemp);
        $this->sensorTemp->simularMudancaTemperatura($tempDTO->toTemperatura());
        
        // Simular requisição POST /api/modo
        $requestModo = ['modo' => 'manual', 'origem' => 'WebInterface'];
        $modoDTO = new ModoOperacaoInputDTO(
            modo: $requestModo['modo'],
            origem: $requestModo['origem']
        );
        $this->central->setModo($modoDTO->toModoOperacao());
        
        // Simular requisição GET /api/status
        $statusResponse = $this->central->obterStatus();
        $this->assertNotNull($statusResponse);
        $this->assertJson($statusResponse->toJson());
        
        // Simular requisição GET /api/historico
        $historicoResponse = $this->central->obterHistorico();
        $this->assertGreaterThan(0, $historicoResponse->total);
        
        // Validar que todo o fluxo funcionou
        $this->assertTrue($this->ventilador->getStatus()->ehLigado());
        $this->assertEquals(3, $this->ventilador->getVelocidade()->valor());
        $this->assertEquals(ModoOperacao::MANUAL, $this->central->getModo());
    }

    public function testTodosDesignPatternsIntegrados(): void
    {
        /**
         * Este teste valida a integração de todos os Design Patterns:
         * 
         * 1. Command Pattern - Comandos executáveis com histórico
         * 2. Strategy Pattern - Estratégias de temperatura
         * 3. Factory Pattern - Criação de estratégias
         * 4. Observer Pattern - Sistema de logging
         * 5. Mediator Pattern - CentralVentilador coordenando tudo
         */
        
        // 1. COMMAND PATTERN: Executar e desfazer comandos
        $this->controleRemoto->pressionarBotaoLigar(); // Command executado
        $this->assertTrue($this->ventilador->getStatus()->ehLigado());
        
        $this->appCelular->desfazer(); // Command desfeito
        $this->assertFalse($this->ventilador->getStatus()->ehLigado());
        
        // 2. STRATEGY PATTERN + 3. FACTORY PATTERN: Diferentes temperaturas
        $this->central->setModo(ModoOperacao::AUTOMATICO);
        
        $this->sensorTemp->simularMudancaTemperatura(Temperatura::criar(25.0)); // Estratégia Agradável
        $this->assertEquals(1, $this->ventilador->getVelocidade()->valor());
        
        $this->sensorTemp->simularMudancaTemperatura(Temperatura::criar(35.0)); // Estratégia Alta
        $this->assertEquals(3, $this->ventilador->getVelocidade()->valor());
        
        // 4. OBSERVER PATTERN: Logs registrados
        $this->assertGreaterThan(0, count($this->logger->getLogs()));
        
        // 5. MEDIATOR PATTERN: Central coordenou tudo
        $statusFinal = $this->central->obterStatus();
        $this->assertNotNull($statusFinal);
        $this->assertTrue($statusFinal->ligado);
        
        // ASSERT: Sistema totalmente integrado e funcional
        $this->assertTrue(true, "Todos os Design Patterns estão integrados e funcionando");
    }

    // tearDown removido para evitar atribuição de null em propriedades tipadas não anuláveis
}
