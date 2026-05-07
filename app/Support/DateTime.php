<?php

namespace App\Support;

use Carbon\CarbonInterface;

class DateTime
{
    public static function display(?CarbonInterface $value): ?string
    {
        return $value?->setTimezone(config('app.display_timezone'))?->format('d/m/Y \\à\\s H:i');
    }
}

