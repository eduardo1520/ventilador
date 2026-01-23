<?php 

require_once __DIR__ . '/vendor/autoload.php';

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

// ============================================================================
// FUNÇÕES AUXILIARES PARA OUTPUT
// ============================================================================

function exibirHeader(string $titulo, int $largura = 80): void {
    echo "\n" . str_repeat("=", $largura) . "\n";
    echo $titulo . "\n";
    echo str_repeat("=", $largura) . "\n";
}

function exibirSecao(string $titulo, int $largura = 80): void {
    echo "\n" . str_repeat("-", $largura) . "\n";
    echo $titulo . "\n";
    echo str_repeat("-", $largura) . "\n";
}

function demonstrarControleRemoto(ControleRemoto $controle): void {
    exibirSecao("CENÁRIO 1: Controle Remoto com Value Objects");
    $controle->pressionarBotaoLigar();
    $controle->pressionarBotaoVelocidade(Velocidade::media());
}

function demonstrarAppCelular(AppCelular $app): void {
    exibirSecao("CENÁRIO 2: App com Velocidades Tipadas");
    $app->ajustarVelocidade(Velocidade::maxima());
    $app->ajustarVelocidade(Velocidade::minima());
}

function demonstrarHistorico(CentralVentilador $central, AppCelular $app): void {
    exibirSecao("CENÁRIO 3: Histórico e Undo/Redo com DTO");
    
    $historicoDTO = $central->obterHistorico();
    echo "\n📜 Histórico (Total: {$historicoDTO->total}):\n";
    foreach ($historicoDTO->comandos as $cmd) {
        echo "  {$cmd->numero}. {$cmd->descricao} [{$cmd->tipo}]\n";
    }
    
    $info = $historicoDTO->toArray();
    echo "\nℹ️  Pode desfazer: " . ($info['pode_desfazer'] ? 'Sim' : 'Não') . "\n";
    echo "ℹ️  Pode refazer: " . ($info['pode_refazer'] ? 'Sim' : 'Não') . "\n";
    
    $app->desfazer();
    $app->refazer();
}

function demonstrarSensorTemperatura(SensorTemperatura $sensor): void {
    exibirSecao("CENÁRIO 4: Sensor com Temperature Value Object");
    $sensor->simularMudancaTemperatura(Temperatura::criar(32.0));
    $sensor->simularMudancaTemperatura(Temperatura::criar(20.0));
}

function demonstrarModoManual(CentralVentilador $central, SensorTemperatura $sensor, AppCelular $app): void {
    exibirSecao("CENÁRIO 5: Modo Manual (Enum)");
    $central->setModo(ModoOperacao::MANUAL);
    $sensor->simularMudancaTemperatura(Temperatura::criar(35.0));
    $app->ajustarVelocidade(Velocidade::media());
}

function demonstrarStatusSistema(CentralVentilador $central): void {
    exibirSecao("CENÁRIO 6: Status do Sistema com DTO de Saída");
    
    $statusDTO = $central->obterStatus();
    echo "\n📊 Status do Sistema:\n";
    echo "  • Status: " . $statusDTO->status . "\n";
    echo "  • Ligado: " . ($statusDTO->ligado ? 'Sim' : 'Não') . "\n";
    echo "  • Velocidade: " . $statusDTO->velocidade . "\n";
    echo "  • Modo: " . $statusDTO->modo . "\n";
    echo "  • Intensidade Luz: " . $statusDTO->intensidadeLuz . "%\n";
    echo "  • Total Comandos: " . $statusDTO->totalComandos . "\n";
    
    echo "\n📋 JSON do Status (StatusVentiladorDTO):\n";
    echo $statusDTO->toJson() . "\n";
}

function demonstrarComandoInputDTO(): void {
    exibirSecao("CENÁRIO 7: Uso de ComandoInputDTO");
    
    try {
        $comandoDTO = ComandoInputDTO::ajustarVelocidade(2, 'API');
        echo "✅ ComandoInputDTO criado: {$comandoDTO->tipo}\n";
        echo "   • Velocidade: {$comandoDTO->velocidade}\n";
        echo "   • Origem: {$comandoDTO->origem}\n";
        echo "   • Value Object: " . $comandoDTO->getVelocidade() . "\n";
        
        echo "\n❌ Tentando criar comando com velocidade inválida (5)...\n";
        $invalido = ComandoInputDTO::ajustarVelocidade(5, 'Teste');
    } catch (\InvalidArgumentException $e) {
        echo "   ⚠️  Erro capturado: {$e->getMessage()}\n";
    }
}

function demonstrarTemperaturaInputDTO(): void {
    exibirSecao("CENÁRIO 8: Uso de TemperaturaInputDTO");
    
    try {
        $tempDTO = new TemperaturaInputDTO(
            celsius: 27.5,
            fonte: 'SensorIoT_001',
            timestamp: date('Y-m-d H:i:s')
        );
        echo "✅ TemperaturaInputDTO criado:\n";
        echo "   • Temperatura: {$tempDTO->celsius}°C\n";
        echo "   • Fonte: {$tempDTO->fonte}\n";
        echo "   • Timestamp: {$tempDTO->getTimestamp()}\n";
        echo "   • Value Object: " . $tempDTO->toTemperatura() . "\n";
        
        echo "\n✅ Criando a partir de array (simulando JSON/API):\n";
        $dadosApi = ['celsius' => 24.0, 'fonte' => 'API_Externa'];
        $tempDTO2 = TemperaturaInputDTO::fromArray($dadosApi);
        echo "   • Temperatura: {$tempDTO2->celsius}°C de {$tempDTO2->fonte}\n";
        
        echo "\n❌ Tentando criar temperatura fora do range (-50°C a 60°C)...\n";
        $invalida = new TemperaturaInputDTO(celsius: 100.0);
    } catch (\InvalidArgumentException $e) {
        echo "   ⚠️  Erro capturado: {$e->getMessage()}\n";
    }
}

function demonstrarModoOperacaoInputDTO(): void {
    exibirSecao("CENÁRIO 9: Uso de ModoOperacaoInputDTO");
    
    try {
        $modoDTO = ModoOperacaoInputDTO::automatico('WebInterface');
        echo "✅ ModoOperacaoInputDTO criado:\n";
        echo "   • Modo: {$modoDTO->modo}\n";
        echo "   • Origem: {$modoDTO->origem}\n";
        $modoEnum = $modoDTO->toModoOperacao();
        echo "   • Enum: {$modoEnum->value} {$modoEnum->emoji()}\n";
        
        echo "\n✅ Suporte a acentuação:\n";
        $modoAcento = new ModoOperacaoInputDTO('automático', 'Usuario');
        echo "   • Entrada: {$modoAcento->modo}\n";
        echo "   • Enum: {$modoAcento->toModoOperacao()->value}\n";
        
        echo "\n❌ Tentando criar modo inválido...\n";
        $invalido = new ModoOperacaoInputDTO('modo_xyz');
    } catch (\InvalidArgumentException $e) {
        echo "   ⚠️  Erro capturado: {$e->getMessage()}\n";
    }
}

function demonstrarAPIRest(CentralVentilador $central): void {
    exibirHeader("🌐 PARTE 3: SIMULAÇÃO DE API REST COM DTOs");
    
    // POST /api/comandos
    echo "\n📨 POST /api/comandos\n";
    $requestBody = '{"tipo":"ajustar_velocidade","velocidade":3,"origem":"MobileApp"}';
    echo "Request: {$requestBody}\n";
    $dados = json_decode($requestBody, true);
    $apiComandoDTO = new ComandoInputDTO(
        tipo: $dados['tipo'],
        velocidade: $dados['velocidade'] ?? null,
        origem: $dados['origem'] ?? null
    );
    echo "✅ DTO validado e processado\n";
    echo "   • Comando: {$apiComandoDTO->tipo}\n";
    echo "   • Velocidade VO: " . $apiComandoDTO->getVelocidade() . "\n";
    
    // POST /api/temperatura
    echo "\n📨 POST /api/temperatura\n";
    $requestBody = '{"celsius":28.5,"fonte":"SensorExterno"}';
    echo "Request: {$requestBody}\n";
    $apiTempDTO = TemperaturaInputDTO::fromArray(json_decode($requestBody, true));
    echo "✅ DTO validado e convertido\n";
    echo "   • Temperatura VO: " . $apiTempDTO->toTemperatura() . "\n";
    
    // GET /api/status
    echo "\n📤 GET /api/status\n";
    $responseDTO = $central->obterStatus();
    echo "Response:\n";
    echo $responseDTO->toJson() . "\n";
    
    // GET /api/historico
    echo "\n📤 GET /api/historico\n";
    $historicoResponseDTO = $central->obterHistorico();
    echo "Response:\n";
    echo json_encode($historicoResponseDTO->toArray(), JSON_PRETTY_PRINT) . "\n";
}

function demonstrarSistemaLogs(Logger $logger): void {
    exibirHeader("📝 PARTE 4: SISTEMA DE LOGS COM DTOs");
    
    echo "\nTotal de logs capturados: " . count($logger->getLogs()) . "\n";
    echo "\n📋 Últimos 3 logs (LogEventoDTO):\n";
    $logs = array_slice($logger->getLogsAsArray(), -3);
    foreach ($logs as $log) {
        echo "  • [{$log['timestamp']}] {$log['tipo']}\n";
        echo "    Dados: " . json_encode($log['dados']) . "\n";
    }
}

function exibirResumoArquitetura(): void {
    exibirHeader("✨ ARQUITETURA IMPLEMENTADA");
    
    echo "\n🏗️  Design Patterns:\n";
    echo "  ✓ Command Pattern - Comandos executáveis com Undo/Redo\n";
    echo "  ✓ Strategy Pattern - Estratégias por faixa de temperatura\n";
    echo "  ✓ Factory Pattern - Criação de estratégias\n";
    echo "  ✓ Observer Pattern - Sistema de logging\n";
    echo "  ✓ Mediator Pattern - Central coordenando componentes\n";
    
    echo "\n🎯 Princípios SOLID:\n";
    echo "  ✓ Single Responsibility - Cada classe tem uma responsabilidade\n";
    echo "  ✓ Open/Closed - Extensível via strategies e commands\n";
    echo "  ✓ Liskov Substitution - Interfaces bem definidas\n";
    echo "  ✓ Interface Segregation - Contratos específicos\n";
    echo "  ✓ Dependency Inversion - Injeção de dependências\n";
    
    echo "\n📦 Value Objects e DTOs:\n";
    echo "  ✓ Value Objects - Validação centralizada (Velocidade, Temperatura)\n";
    echo "  ✓ Enums - Tipos seguros (ModoOperacao, TipoComando, TipoEvento)\n";
    echo "  ✓ DTOs de Entrada - Validação de dados recebidos\n";
    echo "  ✓ DTOs de Saída - Estruturação de respostas\n";
    echo "  ✓ Imutabilidade - readonly properties (PHP 8.1+)\n";
    echo "  ✓ Type Safety - Tipagem forte em toda API\n";
    
    echo "\n🔒 Benefícios Alcançados:\n";
    echo "  ✓ Código testável e manutenível\n";
    echo "  ✓ APIs com contratos claros\n";
    echo "  ✓ Validação automática de entrada\n";
    echo "  ✓ Conversão segura entre tipos\n";
    echo "  ✓ Separação de responsabilidades por camada\n";
    echo "  ✓ Facilita integração com APIs REST\n";
    
    echo "\n" . str_repeat("=", 80) . "\n";
}

// ============================================================================
// EXECUÇÃO PRINCIPAL
// ============================================================================

exibirHeader("🌀 SISTEMA DE CONTROLE DE VENTILADOR - DEMONSTRAÇÃO COMPLETA");

// Inicialização
$ventilador = new Ventilador();
$dimmer = new Dimmer();
$controleRemoto = new ControleRemoto();
$appCelular = new AppCelular();
$sensorTemp = new SensorTemperatura();
$logger = new Logger();
$invocador = new InvocadorComandos();

$central = new CentralVentilador($invocador);
$central->registrarComponentes(
    $ventilador,
    $dimmer,
    [$controleRemoto, $appCelular, $sensorTemp]
);
$central->registrarObserver($logger);

// PARTE 1: Operações Básicas
exibirHeader("📱 PARTE 1: OPERAÇÕES BÁSICAS DO SISTEMA");
demonstrarControleRemoto($controleRemoto);
demonstrarAppCelular($appCelular);
demonstrarHistorico($central, $appCelular);
demonstrarSensorTemperatura($sensorTemp);
demonstrarModoManual($central, $sensorTemp, $appCelular);
demonstrarStatusSistema($central);

// PARTE 2: DTOs de Entrada
exibirHeader("📦 PARTE 2: DTOs DE ENTRADA - VALIDAÇÃO E CONVERSÃO");
demonstrarComandoInputDTO();
demonstrarTemperaturaInputDTO();
demonstrarModoOperacaoInputDTO();

// PARTE 3: API REST
demonstrarAPIRest($central);

// PARTE 4: Sistema de Logs
demonstrarSistemaLogs($logger);

// Resumo Final
exibirResumoArquitetura();
