<?php
namespace App\Common\Presentation\Components;

use DateTimeInterface;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class TimelineItem
{
    public string $title;
    public DateTimeInterface $date;
    public string $description;
    public bool $current = false;
}
