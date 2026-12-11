<?php

namespace App\Enum;

enum PropertyType: string
{
    case HOUSE = "house";
    case APARTMENT = "appartement";
    case VILLA = "villa";
    case STOREFRONT = "storeFront";
    case OFFICE = "office";
    case WAREHOUSE = "warehouse";

    public function label(): string
    {
        return match ($this) {
            self::HOUSE => 'Maison',
            self::APARTMENT => 'Appartement',
            self::VILLA => 'Villa',
            self::STOREFRONT => 'Local commercial',
            self::OFFICE => 'Bureau',
            self::WAREHOUSE => 'Entrepôt'
        };
    }
}
