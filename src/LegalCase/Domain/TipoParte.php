<?php
namespace App\LegalCase\Domain;

enum TipoParte: string
{
    case PessoaFisica = 'PF';
    case PessoaJuridica = 'PJ';
}
