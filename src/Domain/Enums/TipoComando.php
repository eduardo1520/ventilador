<?php

namespace Src\Domain\Enums;

enum TipoComando: string 
{
    case LIGAR = 'ligar';
    case DESLIGAR = 'desligar';
    case AJUSTAR_VELOCIDADE = 'ajustar_velocidade';
    case MACRO = 'macro';
}