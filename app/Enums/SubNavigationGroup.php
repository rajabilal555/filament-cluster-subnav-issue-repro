<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum SubNavigationGroup implements HasLabel
{
    case One;
    case Two;
    case ThirtyThree;

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::One => 'One 1',
            self::Two => 'Two 2',
            self::ThirtyThree => 'Thirty Three',
        };
    }
}
