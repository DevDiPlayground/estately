<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\ListingStatus;
use App\Enums\PropertyType;
use App\Models\Property;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Url;
use Spatie\LaravelData\Data;

class PropertyData extends Data
{
    public function __construct(
        #[Max(160)]
        public string $title,
        #[Max(5000)]
        public string $description,
        public PropertyType $type,
        public ListingStatus $status,
        #[Min(0)]
        public float $price,
        #[Min(0), Max(50)]
        public int $bedrooms,
        #[Min(0), Max(50)]
        public int $bathrooms,
        #[Min(0)]
        public int $area,
        #[Max(180)]
        public string $address,
        #[Max(120)]
        public string $city,
        #[Max(120)]
        public string $state,
        #[Url, Max(2048)]
        public string $image_url,
        public ?int $year_built = null,
        public bool $is_featured = false,
    ) {
    }

    public static function fromModel(Property $property): self
    {
        return new self(
            title: $property->title,
            description: $property->description,
            type: $property->type,
            status: $property->status,
            price: (float) $property->price,
            bedrooms: $property->bedrooms,
            bathrooms: $property->bathrooms,
            area: $property->area,
            address: $property->address,
            city: $property->city,
            state: $property->state,
            image_url: $property->image_url,
            year_built: $property->year_built,
            is_featured: $property->is_featured,
        );
    }
}
