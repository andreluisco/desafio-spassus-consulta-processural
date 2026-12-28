<?php
namespace App\Common\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class StateMessage
{
    /**
     * Default variant
     */
    private const DEFAULT_VARIANT = 'neutral';

    /**
     * List of available variants
     */
    private const VARIANTS = [
        'neutral',
        'warning',
        'danger',
    ];

    public string $title;
    public string $text;
    public ?string $icon = null;
    public bool $loading = false;
    public string $variant;
    public ?array $button = null;

    public function mount(?string $variant = null): void
    {
        /**
         * Check if its in the variant list
         * If not, fallback to default variant
         */
        $this->variant = in_array(
            $variant,
            self::VARIANTS,
            true
        ) ? $variant : self::DEFAULT_VARIANT;
    }
}
