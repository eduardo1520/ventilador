# 🌀 Sistema de Controle de Ventilador

Sistema de controle de ventilador com arquitetura em camadas (DDD), implementando diversos design patterns e boas práticas de Clean Architecture.

## 🎯 Design Patterns Implementados

- **Command Pattern** - Comandos executáveis com suporte a Undo/Redo
- **Strategy Pattern** - Estratégias de ajuste baseadas em temperatura
- **Factory Pattern** - Criação de estratégias de temperatura
- **Observer Pattern** - Sistema de logging e notificações
- **Mediator Pattern** - Coordenação entre componentes via Central

## 🏗️ Arquitetura em Camadas

```
src/
├── Domain/                    # Camada de Domínio (Regras de Negócio)
│   ├── Commands/             # Command Pattern
│   ├── Strategies/           # Strategy Pattern
│   ├── Factories/            # Factory Pattern
│   ├── Entities/             # Entidades (Ventilador, Dimmer)
│   ├── ValueObjects/         # Value Objects (Velocidade, Temperatura)
│   ├── Enums/                # Enumerações
│   └── Contracts/            # Interfaces e Abstrações
│
├── Application/              # Camada de Aplicação (Casos de Uso)
│   ├── Services/             # Serviços de Aplicação
│   ├── Commands/             # Invocador de Comandos
│   └── DTOs/                 # Data Transfer Objects (Input/Output)
│
└── Infrastructure/           # Camada de Infraestrutura (Detalhes Técnicos)
    ├── Devices/              # Controles (Remoto, App)
    ├── Sensors/              # Sensores de Temperatura
    └── Logging/              # Sistema de Logs
```

## 📦 Componentes Principais

### Domain Layer

#### Commands (Command Pattern)
- `LigarVentiladorCommand` - Liga o ventilador
- `DesligarVentiladorCommand` - Desliga o ventilador
- `AjustarVelocidadeCommand` - Ajusta velocidade
- `MacroCommand` - Executa múltiplos comandos

#### Strategies (Strategy Pattern)
- `TemperaturaAltaEstrategia` - Temperatura ≥ 30°C
- `TemperaturaModeradaEstrategia` - Temperatura 26-29°C
- `TemperaturaAgradavelEstrategia` - Temperatura 23-25°C
- `TemperaturaBaixaEstrategia` - Temperatura < 23°C

#### Entities
- `Ventilador` - Entidade principal do ventilador
- `Dimmer` - Controlador de intensidade de luz

#### Value Objects
- `Velocidade` - Velocidade do ventilador (0-3)
- `Temperatura` - Temperatura em Celsius
- `StatusVentilador` - Status (Ligado/Desligado)
- `IntensidadeLuz` - Intensidade de luz (0-100%)

#### Enums
- `TipoComando` - Tipos de comandos
- `TipoEvento` - Tipos de eventos
- `ModoOperacao` - Manual/Automático
- `FaixaTemperatura` - Faixas de temperatura

### Application Layer

- `CentralVentilador` - Coordena todos os componentes (Mediator)
- `InvocadorComandos` - Gerencia histórico e execução (Undo/Redo)

#### DTOs (Data Transfer Objects)

**Input DTOs** - Recebem e validam dados de entrada:
- `ComandoInputDTO` - Comandos do usuário com validação
- `TemperaturaInputDTO` - Dados de temperatura com metadados
- `ModoOperacaoInputDTO` - Mudança de modo de operação

**Output DTOs** - Estruturam dados de saída:
- `StatusVentiladorDTO` - Status completo do sistema
- `HistoricoDTO` - Histórico de comandos executados
- `ComandoHistoricoDTO` - Detalhes de um comando no histórico
- `LogEventoDTO` - Eventos do sistema para logging

### Infrastructure Layer

- `ControleRemoto` - Controle remoto físico
- `AppCelular` - Aplicativo mobile
- `SensorTemperatura` - Sensor de temperatura
- `Logger` - Sistema de logging (Observer)

## 🚀 Como Executar

1. **Instalar dependências:**
   ```bash
   composer install
   ```

2. **Gerar autoload:**
   ```bash
   composer dump-autoload
   ```

3. **Executar a demonstração completa:**
   ```bash
   php start.php
   ```
   
   O arquivo `start.php` demonstra:
   - ✅ Operações básicas do sistema
   - ✅ Uso de DTOs de entrada (validação)
   - ✅ Uso de DTOs de saída (estruturação)
   - ✅ Simulação de API REST
   - ✅ Sistema de logs estruturado
   - ✅ Todos os design patterns implementados

## 💡 Funcionalidades

### Controle Manual
- Ligar/Desligar via controle remoto ou app
- Ajustar velocidade (0-3)
- Histórico de comandos
- Undo/Redo de operações

### Modo Automático
- Ajuste automático baseado em temperatura
- Estratégias diferentes por faixa de temperatura
- Sincronização com dimmer de luz

### Sistema de Logging
- Registro de todos os eventos
- Histórico com timestamp
- Padrão Observer para notificações
- DTOs estruturados para logs

### DTOs para APIs
- Validação de entrada de dados
- Contratos claros para requisições/respostas
- Suporte a JSON (toArray/fromArray)
- Conversão segura para Value Objects

## 🎨 Boas Práticas Implementadas

✅ **Clean Architecture** - Separação em camadas bem definidas  
✅ **SOLID Principles** - Código coeso e desacoplado  
✅ **Design Patterns** - Padrões GoF aplicados adequadamente  
✅ **Value Objects** - Validação e encapsulamento  
✅ **Type Safety** - Uso de enums e types do PHP 8.1+  
✅ **PSR-4 Autoloading** - Autoload padrão do Composer  
✅ **Dependency Injection** - Inversão de dependências  
✅ **DTOs** - Transferência de dados estruturada e validada  

## 📋 Requisitos

- PHP 8.1 ou superior
- Composer

## 🔧 Estrutura de Namespaces

```php
Src\Domain\Entities\*          # Entidades
Src\Domain\ValueObjects\*      # Value Objects
Src\Domain\Commands\*          # Commands
Src\Domain\Strategies\*        # Strategies
Src\Domain\Factories\*         # Factories
Src\Domain\Contracts\*         # Interfaces
Src\Application\Services\*     # Application Services
Src\Application\DTOs\*         # Data Transfer Objects
Src\Infrastructure\*           # Infrastructure
```

## 📝 Exemplo de Uso

```php
use Src\Domain\Entities\Ventilador;
use Src\Domain\ValueObjects\Velocidade;
use Src\Application\Services\CentralVentilador;
use Src\Application\Commands\InvocadorComandos;

$ventilador = new Ventilador();
$invocador = new InvocadorComandos();
$central = new CentralVentilador($invocador);
$central->registrarComponentes($ventilador, $dimmer);

// Modo Manual
$controleRemoto->pressionarBotaoLigar();
$controleRemoto->pressionarBotaoVelocidade(Velocidade::maxima());

// Modo Automático
$central->setModo(ModoOperacao::AUTOMATICO);
$sensor->simularMudancaTemperatura(Temperatura::criar(32.0));

// Obter Status via DTO
$statusDTO = $central->obterStatus();
echo $statusDTO->toJson();
```

## 📚 Aprendizados

Este projeto demonstra:
- Aplicação prática de Design Patterns
- Arquitetura em Camadas (DDD)
- Separação de responsabilidades
- Testabilidade e manutenibilidade
- Type Safety com PHP moderno
- DTOs para contratos claros de API
- Dependency Injection para desacoplamento