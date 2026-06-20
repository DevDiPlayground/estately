<?php

declare(strict_types=1);

namespace App\Enums;

enum ListingStatus: string
{
    case ForSale = 'for_sale';
    case ForRent = 'for_rent';

    public function label(): string
    {
        return match ($this) {
            self::ForSale => 'For Sale',
            self::ForRent => 'For Rent',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ForSale => 'badge--sale',
            self::ForRent => 'badge--rent',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status) => [$status->value => $status->label()])
            ->all();
    }
}
