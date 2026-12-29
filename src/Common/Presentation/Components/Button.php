<?php

namespace App\Common\Presentation\Components;

use LogicException;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Symfony\UX\TwigComponent\Attribute\PostMount;

#[AsTwigComponent]
final class Button
{
    /**
     * Default variant for buttons is "primary".
     * if no variant is specified it will be styled as a primary
     */
    private const DEFAULT_VARIANT = 'primary';
    /**
     * Default variant for icons is "link"
     * if no variant is specified when type icon,
     * it will be styled as a link button
     */
    private const DEFAULT_ICON_VARIANT = 'link';

    private const VARIANTS = [
        'primary',
        'secondary',
        'link'
    ];

    public string $label;
    public string $variant;
    public ?string $icon = null;
    public bool $iconOnly = false;

    /**
     * With an address, the button is a link
     */
    public ?string $href = null;

    public function mount(
        ?string $variant = null,
        bool $iconOnly = false
    ): void {
        $default = $iconOnly
            ? self::DEFAULT_ICON_VARIANT
            : self::DEFAULT_VARIANT;

        $this->iconOnly = $iconOnly;

        $this->variant = in_array(
            $variant,
            self::VARIANTS,
            true
        ) ? $variant : $default;
    }

    #[PostMount]
    public function ensureIconOnlyHasIcon(): void
    {
        if ($this->iconOnly && !$this->icon) {
            throw new LogicException(
                sprintf(
                    'Button "%s" is icon only, but has no icon.',
                    $this->label
                )
            );
        }
    }
}
