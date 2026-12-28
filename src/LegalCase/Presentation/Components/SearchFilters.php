<?php
namespace App\LegalCase\Presentation\Components;

use App\LegalCase\Domain\Situacao;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class SearchFilters
{
    public string $number = '';
    public string $party = '';
    public string $situation = '';

    /**
     * @return array<string, string>
     */
    public function situations(): array
    {
        $options = ['' => 'Todas'];

        foreach (Situacao::cases() as $situation) {
            $options[$situation->value] = $situation->label();
        }

        return $options;
    }
}
