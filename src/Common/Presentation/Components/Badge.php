<?php
namespace App\Common\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class Badge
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
        'info',
        'warning',
        'success',
    ];

    public string $label;
    public string $variant;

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
