<?php 

namespace Src\Application\Services;

use Src\Domain\Contracts\SistemaVentilador;
use Src\Domain\Contracts\Observer;
use Src\Domain\Contracts\Command;
use Src\Domain\Entities\Ventilador;
use Src\Domain\Entities\Dimmer;
use Src\Domain\Enums\ModoOperacao;
use Src\Domain\Enums\TipoEvento;
use Src\Domain\ValueObjects\Temperatura;
use Src\Domain\Commands\LigarVentiladorCommand;
use Src\Domain\Commands\DesligarVentiladorCommand;
use Src\Domain\Commands\AjustarVelocidadeCommand;
use Src\Domain\Factories\EstrategiaTemperaturaFactory;
use Src\Application\Commands\InvocadorComandos;
use Src\Application\DTOs\StatusVentiladorDTO;
use Src\Application\DTOs\HistoricoDTO;
use Src\Application\DTOs\ComandoHistoricoDTO;

class CentralVentilador implements SistemaVentilador 
{
    private ?Ventilador $ventilador = null;
    private ?Dimmer $dimmer = null;
    private array $controlesEntrada = [];
    private InvocadorComandos $invocador;
    private array $observers = [];
    private ModoOperacao $modo;

    public function __construct(InvocadorComandos $invocador) 
    {
        $this->invocador = $invocador;
        $this->modo = ModoOperacao::AUTOMATICO;
    }
    
    public function registrarComponentes(
        Ventilador $ventilador,
        Dimmer $dimmer,
        array $controlesEntrada = []
    ): void {
        $this->ventilador = $ventilador;
        $this->dimmer = $dimmer;
        
        foreach ($controlesEntrada as $controle) {
            if (method_exists($controle, 'setMediador')) {
                $controle->setMediador($this);
                $this->controlesEntrada[] = $controle;
            }
        }
    }
    
    public function registrarObserver(Observer $observer): void 
    {
        $this->observers[] = $observer;
    }
    
    private function notificarObservers(TipoEvento $evento, array $dados): void 
    {
        foreach ($this->observers as $observer) {
            $observer->atualizar($evento, $dados);
        }
    }
    
    public function setModo(ModoOperacao $modo): void 
    {
        $this->modo = $modo;
        echo "🔄 Modo: {$modo->emoji()} {$modo->value}\n";
        $this->notificarObservers(TipoEvento::MODO_ALTERADO, ['modo' => $modo->value]);
    }

    public function getModo(): ModoOperacao
    {
        return $this->modo;
    }
    
    public function notificar(object $remetente, string $evento, mixed $dados = null): void 
    {
        $origem = basename(str_replace('\\', '/', get_class($remetente)));
        
        match ($evento) {
            'ligar_ventilador' => $this->executarComando(
                new LigarVentiladorCommand($this->ventilador),
                $origem
            ),
            
            'desligar_ventilador' => $this->executarComando(
                new DesligarVentiladorCommand($this->ventilador, $this->dimmer),
                $origem
            ),
            
            'ajustar_velocidade' => $this->executarComando(
                new AjustarVelocidadeCommand($this->ventilador, $this->dimmer, $dados),
                $origem
            ),
            
            'temperatura_alterada' => $this->processarTemperatura($dados),
            
            'desfazer' => $this->invocador->desfazer(),
            
            'refazer' => $this->invocador->refazer(),
            
            default => throw new \InvalidArgumentException("Evento desconhecido: {$evento}")
        };
    }
    
    private function executarComando(Command $comando, string $origem): void 
    {
        echo "📱 Central: '{$comando->getDescricao()}' de {$origem}\n";
        $this->invocador->executar($comando);
        
        $this->notificarObservers(TipoEvento::COMANDO_EXECUTADO, [
            'comando' => $comando->getDescricao(),
            'tipo' => $comando->getTipo()->value,
            'origem' => $origem
        ]);
    }
    
    private function processarTemperatura(Temperatura $temp): void 
    {
        echo "🌡️ Central: Temperatura {$temp}\n";
        
        if ($this->modo->ehAutomatico()) {
            $estrategia = EstrategiaTemperaturaFactory::criar($temp);
            $faixa = $estrategia->getFaixa();
            echo "   ℹ️ Faixa: {$faixa->emoji()} {$faixa->value}\n";
            $estrategia->executar($this->ventilador, $this->dimmer);
            
            $this->notificarObservers(TipoEvento::AJUSTE_AUTOMATICO, [
                'temperatura' => $temp->celsius(),
                'faixa' => $faixa->value
            ]);
        } else {
            echo "   ⚠️ Modo manual - ajuste automático desabilitado\n";
        }
    }
    
    public function obterStatus(): StatusVentiladorDTO 
    {
        $ventStatus = $this->ventilador->getStatus();
        return new StatusVentiladorDTO(
            status: $ventStatus->value,
            ligado: $ventStatus->ehLigado(),
            velocidade: $this->ventilador->getVelocidade()->valor(),
            modo: $this->modo->value,
            intensidadeLuz: $this->dimmer->getIntensidade()->porcentagem(),
            totalComandos: count($this->invocador->getHistorico())
        );
    }
    
    public function obterHistorico(): HistoricoDTO
    {
        $historico = $this->invocador->getHistorico();
        $comandos = [];
        
        foreach ($historico as $index => $comando) {
            $comandos[] = new ComandoHistoricoDTO(
                numero: $index + 1,
                descricao: $comando['descricao'],
                tipo: $comando['tipo']
            );
        }
        
        return new HistoricoDTO(
            comandos: $comandos,
            posicaoAtual: $this->invocador->getPosicaoAtual(),
            total: count($historico)
        );
    }
}
