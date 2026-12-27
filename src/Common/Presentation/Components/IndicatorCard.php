<?php
namespace App\Common\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class IndicatorCard
{
    /**
     * Used when no variant, or an unknown one, is given
     */
    private const DEFAULT_VARIANT = 'neutral';

    private const VARIANTS = [
        'neutral',
        'info',
        'warning',
        'success',
    ];

    public string $label;
    public int $value;
    public string $icon;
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
