<?php
namespace App\LegalCase\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class SituationBadge
{
    /**
     * Text and colour of each situation, as in Figma
     */
    private const SITUATIONS = [
        'andamento' => [
            'label' => 'Em andamento',
            'variant' => 'info',
        ],
        'aguardando' => [
            'label' => 'Aguardando ato',
            'variant' => 'warning',
        ],
        'baixado' => [
            'label' => 'Baixado',
            'variant' => 'success',
        ],
    ];

    public string $situation;

    public function label(): string
    {
        return self::SITUATIONS[$this->situation]['label'];
    }

    public function variant(): string
    {
        return self::SITUATIONS[$this->situation]['variant'];
    }
}
