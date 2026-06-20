<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\ListingStatus;
use App\Enums\PropertyType;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class PropertyFilterData extends Data
{
    public function __construct(
        public string|Optional|null $search = null,
        public PropertyType|Optional|null $type = null,
        public ListingStatus|Optional|null $status = null,
        public string|Optional|null $city = null,
        public float|Optional|null $min_price = null,
        public float|Optional|null $max_price = null,
        public int|Optional|null $bedrooms = null,
        public string|Optional|null $sort = null,
    ) {
    }

    public function value(string $key): mixed
    {
        $value = $this->{$key} ?? null;

        return $value instanceof Optional ? null : $value;
    }
}
