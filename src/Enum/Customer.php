<?php

namespace App\Enum;

enum Customer: string
{
    case TOBUY = "tobuy";
    case FORRENT = "forRent";

    public function label(): string
    {
        return match ($this) {
            self::TOBUY => "Acheter",
            self::FORRENT => "Louer"
        };
    }
}
