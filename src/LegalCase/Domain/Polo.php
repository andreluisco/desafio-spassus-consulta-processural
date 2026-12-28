<?php
namespace App\LegalCase\Domain;

/**
 * Role of a party in a case
 */
enum Polo: string
{
    case Autor = 'autor';
    case Reu = 'reu';
    case Terceiro = 'terceiro';
    case Interessado = 'interessado';
}
