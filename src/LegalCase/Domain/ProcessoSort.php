<?php
namespace App\LegalCase\Domain;

/**
 * Options of the "Ordenar por" select
 */
enum ProcessoSort: string
{
    case LastMovement = 'movimentacao';
    case Number = 'processo';
    case Parties = 'partes';
}
