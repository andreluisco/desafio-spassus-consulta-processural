<?php
namespace App\Common\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class Drawer
{
    /**
     * Default placement: opens from the right
     */
    private const DEFAULT_PLACEMENT = 'end';

    /**
     * List of available placements
     */
    private const PLACEMENTS = [
        'start',
        'end',
    ];

    public string $id;
    public string $title;
    public string $placement;

    public function mount(?string $placement = null): void
    {
        /**
         * Check if its in the placement list
         * If not, fallback to default placement
         */
        $this->placement = in_array(
            $placement,
            self::PLACEMENTS,
            true
        ) ? $placement : self::DEFAULT_PLACEMENT;
    }
}
