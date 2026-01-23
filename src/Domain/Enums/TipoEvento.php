<?php 

namespace Src\Domain\Enums;

enum TipoEvento: string 
{
    case COMANDO_EXECUTADO = 'comando_executado';
    case MODO_ALTERADO = 'modo_alterado';
    case AJUSTE_AUTOMATICO = 'ajuste_automatico';
    case TEMPERATURA_ALTERADA = 'temperatura_alterada';
}