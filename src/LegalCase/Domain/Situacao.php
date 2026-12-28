<?php
namespace App\LegalCase\Domain;

enum Situacao: string
{
    case EmAndamento = 'andamento';
    case AguardandoAto = 'aguardando';
    case Baixado = 'baixado';

    public function label(): string
    {
        return match ($this) {
            self::EmAndamento => 'Em andamento',
            self::AguardandoAto => 'Aguardando ato',
            self::Baixado => 'Baixado',
        };
    }
}
