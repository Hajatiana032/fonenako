<?php

namespace App\Enum;

enum PropertyCategory: string
{
    case FORSALE = "forSale";
    case FORRENT = "forRent";

    public function label(): string
    {
        return match ($this) {
            self::FORSALE => "À vendre",
            self::FORRENT => "À louer"
        };
    }
}
