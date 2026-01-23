# 📦 Documentação dos DTOs (Data Transfer Objects)

## Visão Geral

Os DTOs foram implementados na camada de **Application** (`src/Application/DTOs/`) para controlar a transferência de dados entre camadas e fornecer contratos claros para APIs.

## 🎯 Princípios Aplicados

- **Imutabilidade**: Todos os DTOs usam `readonly` properties (PHP 8.1+)
- **Validação**: Validação de dados na construção do objeto
- **Conversão**: Métodos para converter entre DTOs, Value Objects e arrays
- **Type Safety**: Tipagem forte em todos os parâmetros

---

## 📥 DTOs de Entrada (Input)

### 1. ComandoInputDTO

**Propósito**: Receber e validar comandos do usuário

**Campos**:
- `tipo` (string): Tipo do comando (ligar, desligar, ajustar_velocidade, desfazer, refazer)
- `velocidade` (?int): Velocidade do ventilador (0-3), obrigatório para ajustar_velocidade
- `origem` (?string): Origem do comando (opcional)

**Factory Methods**:
```php
ComandoInputDTO::ligar(?string $origem)
ComandoInputDTO::desligar(?string $origem)
ComandoInputDTO::ajustarVelocidade(int $velocidade, ?string $origem)
```

**Validações**:
- Tipo deve ser um dos valores válidos
- Velocidade entre 0 e 3
- Velocidade obrigatória para ajustar_velocidade

**Uso**:
```php
$comando = ComandoInputDTO::ajustarVelocidade(2, 'AppCelular');
$velocidadeVO = $comando->getVelocidade(); // Retorna Velocidade Value Object
```

---

### 2. TemperaturaInputDTO

**Propósito**: Receber dados de temperatura com metadados

**Campos**:
- `celsius` (float): Temperatura em Celsius
- `fonte` (?string): Fonte da leitura (sensor, API, etc.)
- `timestamp` (?string): Timestamp da leitura

**Métodos**:
```php
toTemperatura(): Temperatura          // Converte para Value Object
getTimestamp(): string                // Retorna timestamp (atual se não fornecido)
static fromArray(array $data): self   // Cria a partir de array
```

**Validações**:
- Temperatura entre -50°C e 60°C

**Uso**:
```php
$tempDTO = new TemperaturaInputDTO(
    celsius: 28.5,
    fonte: 'SensorIoT_001'
);
$tempVO = $tempDTO->toTemperatura();

// A partir de JSON/API
$tempDTO = TemperaturaInputDTO::fromArray([
    'celsius' => 30.0,
    'fonte' => 'API_Externa'
]);
```

---

### 3. ModoOperacaoInputDTO

**Propósito**: Validar mudança de modo de operação

**Campos**:
- `modo` (string): automatico, manual ou automático (com acento)
- `origem` (?string): Origem da mudança

**Factory Methods**:
```php
ModoOperacaoInputDTO::automatico(?string $origem)
ModoOperacaoInputDTO::manual(?string $origem)
```

**Métodos**:
```php
toModoOperacao(): ModoOperacao  // Converte para Enum
```

**Validações**:
- Modo deve ser 'automatico', 'automático' ou 'manual'

**Uso**:
```php
$modoDTO = ModoOperacaoInputDTO::automatico('Admin');
$modoEnum = $modoDTO->toModoOperacao(); // ModoOperacao::AUTOMATICO
```

---

## 📤 DTOs de Saída (Output)

### 4. StatusVentiladorDTO

**Propósito**: Retornar status completo do sistema

**Campos**:
- `status` (string): Status atual (ligado/desligado)
- `ligado` (bool): Se está ligado
- `velocidade` (int): Velocidade atual (0-3)
- `modo` (string): Modo de operação
- `intensidadeLuz` (int): Intensidade da luz (0-100)
- `totalComandos` (int): Total de comandos no histórico

**Métodos**:
```php
toArray(): array   // Converte para array associativo
toJson(): string   // Converte para JSON formatado
```

**Uso**:
```php
$statusDTO = $central->obterStatus();
echo $statusDTO->toJson();
// {
//     "status": "ligado",
//     "ligado": true,
//     "velocidade": 2,
//     "modo": "manual",
//     "intensidade_luz": 67,
//     "total_comandos": 5
// }
```

---

### 5. HistoricoDTO

**Propósito**: Retornar histórico de comandos executados

**Campos**:
- `comandos` (array<ComandoHistoricoDTO>): Lista de comandos
- `posicaoAtual` (int): Posição atual no histórico
- `total` (int): Total de comandos

**Métodos**:
```php
toArray(): array   // Inclui pode_desfazer e pode_refazer
toJson(): string   // Converte para JSON
```

**Uso**:
```php
$historicoDTO = $central->obterHistorico();
foreach ($historicoDTO->comandos as $cmd) {
    echo "{$cmd->numero}. {$cmd->descricao}\n";
}

$array = $historicoDTO->toArray();
// [
//     'comandos' => [...],
//     'posicao_atual' => 3,
//     'total' => 4,
//     'pode_desfazer' => true,
//     'pode_refazer' => false
// ]
```

---

### 6. ComandoHistoricoDTO

**Propósito**: Representar um comando no histórico

**Campos**:
- `numero` (int): Número sequencial do comando
- `descricao` (string): Descrição do comando
- `tipo` (string): Tipo do comando

**Métodos**:
```php
toArray(): array
```

---

### 7. LogEventoDTO

**Propósito**: Estruturar eventos de log

**Campos**:
- `timestamp` (string): Timestamp do evento
- `tipo` (string): Tipo do evento
- `dados` (array): Dados associados ao evento
- `nivel` (string): Nível do log (padrão: 'info')

**Métodos**:
```php
toArray(): array
toJson(): string
formatarParaLog(): string  // Formato: [timestamp] tipo: dados
```

**Uso**:
```php
$logDTO = new LogEventoDTO(
    timestamp: date('H:i:s'),
    tipo: 'comando_executado',
    dados: ['comando' => 'Ligar ventilador']
);
echo $logDTO->formatarParaLog();
// [12:30:45] comando_executado: {"comando":"Ligar ventilador"}
```

---

## 🔄 Fluxo de Uso dos DTOs

### Entrada (API REST → Application)

```
JSON Request
    ↓
ComandoInputDTO::fromArray()
    ↓
Validação automática
    ↓
Conversão para Value Objects
    ↓
Domain Layer
```

### Saída (Application → API REST)

```
Domain Layer
    ↓
StatusVentiladorDTO
    ↓
toArray() / toJson()
    ↓
JSON Response
```

---

## ✅ Benefícios Implementados

1. **Validação Centralizada**: Toda validação de entrada acontece no DTO
2. **Contratos Claros**: API tem contratos bem definidos
3. **Imutabilidade**: DTOs não podem ser modificados após criação
4. **Type Safety**: Tipagem forte em todos os campos
5. **Conversão Segura**: Métodos para converter entre tipos
6. **Testabilidade**: DTOs facilitam testes unitários
7. **Documentação**: Estrutura clara do que entra e sai

---

## 🎨 Padrões de Nomenclatura

- **Input DTOs**: Sufixo `InputDTO` (ex: `ComandoInputDTO`)
- **Output DTOs**: Sufixo `DTO` (ex: `StatusVentiladorDTO`)
- **Métodos de conversão**: Prefixo `to` (ex: `toArray()`, `toJson()`)
- **Factory methods**: Nomes descritivos (ex: `ligar()`, `automatico()`)
- **Validação**: Método privado `validar()` chamado no construtor

---

## 📝 Exemplos Práticos

### Simulação de API REST

```php
// POST /api/comandos
$requestBody = json_decode($request->getBody(), true);
$comandoDTO = new ComandoInputDTO(
    tipo: $requestBody['tipo'],
    velocidade: $requestBody['velocidade'] ?? null
);

// Processar comando...

// GET /api/status
$statusDTO = $central->obterStatus();
return response()->json($statusDTO->toArray());
```

### Validação de Entrada

```php
try {
    $tempDTO = new TemperaturaInputDTO(celsius: 100.0);
} catch (\InvalidArgumentException $e) {
    // Retornar erro 400 Bad Request
    return response()->json([
        'error' => $e->getMessage()
    ], 400);
}
```

---

## 🚀 Próximas Melhorias

- [ ] Adicionar DTOs para MacroCommand
- [ ] Criar ResponseDTO genérico para APIs
- [ ] Implementar DTOs para configurações do sistema
- [ ] Adicionar suporte a validação com atributos PHP 8
- [ ] Criar DTOs para relatórios e estatísticas
