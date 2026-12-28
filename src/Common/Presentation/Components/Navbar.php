<?php
namespace App\Common\Presentation\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class Navbar
{
    /**
     * Each link has: label, icon, href and active (optional)
     */
    public array $links = [];
}
