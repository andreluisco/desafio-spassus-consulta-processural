<?php
namespace App\LegalCase\Presentation\Components;

use App\LegalCase\Domain\Situacao;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class SituationBadge
{
    public string $situation;

    public function label(): string
    {
        return Situacao::from($this->situation)->label();
    }

    /**
     * Colour of each situation, as in Figma
     */
    public function variant(): string
    {
        return match (Situacao::from($this->situation)) {
            Situacao::EmAndamento => 'info',
            Situacao::AguardandoAto => 'warning',
            Situacao::Baixado => 'success',
        };
    }
}
