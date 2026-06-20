<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ListingStatus;
use App\Enums\PropertyType;
use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->listings() as $listing) {
            $listing['slug'] = Str::slug($listing['title']);
            Property::query()->updateOrCreate(['slug' => $listing['slug']], $listing);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function listings(): array
    {
        $img = static fn (string $id): string => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=1280&q=80";

        return [
            [
                'title' => 'Skyline Glass Villa',
                'description' => 'A striking architectural villa wrapped in floor-to-ceiling glass, framing uninterrupted skyline views. The open-plan living space flows onto a heated infinity pool, while a chef\'s kitchen with marble surfaces anchors the entertaining wing.',
                'type' => PropertyType::Villa,
                'status' => ListingStatus::ForSale,
                'price' => 2150000,
                'bedrooms' => 5,
                'bathrooms' => 4,
                'area' => 4800,
                'address' => '218 Crestline Drive',
                'city' => 'Los Angeles',
                'state' => 'CA',
                'image_url' => $img('1613490493576-7fde63acd811'),
                'year_built' => 2021,
                'is_featured' => true,
            ],
            [
                'title' => 'Harborfront Modern Loft',
                'description' => 'An industrial-chic loft steps from the marina. Exposed steel beams, polished concrete floors and oversized warehouse windows create a light-soaked canvas. A private rooftop terrace tops off this rare waterfront find.',
                'type' => PropertyType::Apartment,
                'status' => ListingStatus::ForRent,
                'price' => 4200,
                'bedrooms' => 2,
                'bathrooms' => 2,
                'area' => 1500,
                'address' => '47 Wharf Street, Unit 9',
                'city' => 'Seattle',
                'state' => 'WA',
                'image_url' => $img('1502672260266-1c1ef2d93688'),
                'year_built' => 2018,
                'is_featured' => true,
            ],
            [
                'title' => 'Sunlit Garden Townhouse',
                'description' => 'A beautifully restored townhouse blending period detail with contemporary comfort. Three generous floors open onto a landscaped garden, with a south-facing breakfast room and a basement media suite.',
                'type' => PropertyType::Townhouse,
                'status' => ListingStatus::ForSale,
                'price' => 875000,
                'bedrooms' => 4,
                'bathrooms' => 3,
                'area' => 2600,
                'address' => '12 Magnolia Row',
                'city' => 'Brooklyn',
                'state' => 'NY',
                'image_url' => $img('1570129477492-45c003edd2be'),
                'year_built' => 1994,
                'is_featured' => true,
            ],
            [
                'title' => 'Desert Minimalist Retreat',
                'description' => 'Low-slung and serene, this minimalist home embraces the desert landscape. Rammed-earth walls, a courtyard pool and walls of glass dissolve the line between inside and out.',
                'type' => PropertyType::House,
                'status' => ListingStatus::ForSale,
                'price' => 1320000,
                'bedrooms' => 3,
                'bathrooms' => 3,
                'area' => 3100,
                'address' => '900 Cactus Bloom Lane',
                'city' => 'Scottsdale',
                'state' => 'AZ',
                'image_url' => $img('1600596542815-ffad4c1539a9'),
                'year_built' => 2020,
                'is_featured' => false,
            ],
            [
                'title' => 'Downtown Designer Studio',
                'description' => 'A smartly designed studio in the heart of downtown. Custom millwork conceals storage and a fold-away workspace, while a Juliet balcony overlooks the buzzing arts district below.',
                'type' => PropertyType::Studio,
                'status' => ListingStatus::ForRent,
                'price' => 1950,
                'bedrooms' => 1,
                'bathrooms' => 1,
                'area' => 620,
                'address' => '305 Market Avenue, Apt 14B',
                'city' => 'Austin',
                'state' => 'TX',
                'image_url' => $img('1522708323590-d24dbb6b0267'),
                'year_built' => 2016,
                'is_featured' => false,
            ],
            [
                'title' => 'Lakeside Cedar Cabin',
                'description' => 'A warm cedar-clad home on a quiet lake. Vaulted ceilings, a stone fireplace and a wraparound deck make for effortless year-round living, with a private dock just beyond the tree line.',
                'type' => PropertyType::House,
                'status' => ListingStatus::ForSale,
                'price' => 640000,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area' => 2200,
                'address' => '7 Birchwater Trail',
                'city' => 'Denver',
                'state' => 'CO',
                'image_url' => $img('1518780664697-55e3ad937233'),
                'year_built' => 2009,
                'is_featured' => false,
            ],
            [
                'title' => 'Penthouse with Panoramic Terrace',
                'description' => 'Crowning a boutique residential tower, this penthouse offers 360-degree views from a sprawling private terrace. Floor-to-ceiling glass, smart-home automation and a spa-style primary suite define the space.',
                'type' => PropertyType::Condo,
                'status' => ListingStatus::ForSale,
                'price' => 1875000,
                'bedrooms' => 3,
                'bathrooms' => 3,
                'area' => 2400,
                'address' => '1 Summit Place, PH',
                'city' => 'Miami',
                'state' => 'FL',
                'image_url' => $img('1545324418-cc1a3fa10c00'),
                'year_built' => 2022,
                'is_featured' => true,
            ],
            [
                'title' => 'Craftsman Family Home',
                'description' => 'A classic craftsman with timeless curb appeal. Original built-ins, a wide front porch and a renovated kitchen sit on a tree-lined street within a sought-after school district.',
                'type' => PropertyType::House,
                'status' => ListingStatus::ForSale,
                'price' => 720000,
                'bedrooms' => 4,
                'bathrooms' => 2,
                'area' => 2450,
                'address' => '88 Elmridge Court',
                'city' => 'Portland',
                'state' => 'OR',
                'image_url' => $img('1576941089067-2de3c901e126'),
                'year_built' => 1928,
                'is_featured' => false,
            ],
            [
                'title' => 'Riverside Boutique Condo',
                'description' => 'A turn-key condo overlooking the river promenade. Open living, a sleek galley kitchen and a shared rooftop lounge make this an ideal lock-and-leave home base.',
                'type' => PropertyType::Condo,
                'status' => ListingStatus::ForRent,
                'price' => 2750,
                'bedrooms' => 2,
                'bathrooms' => 2,
                'area' => 1180,
                'address' => '64 Riverwalk, Unit 5',
                'city' => 'Chicago',
                'state' => 'IL',
                'image_url' => $img('1565182999561-18d7dc61c393'),
                'year_built' => 2015,
                'is_featured' => false,
            ],
            [
                'title' => 'Hillside Contemporary Estate',
                'description' => 'Perched on a private hillside, this contemporary estate balances dramatic volume with intimate living spaces. A cantilevered pool, home theater and four-car gallery garage complete the offering.',
                'type' => PropertyType::House,
                'status' => ListingStatus::ForSale,
                'price' => 3450000,
                'bedrooms' => 6,
                'bathrooms' => 6,
                'area' => 6200,
                'address' => '255 Vista Ridge',
                'city' => 'San Diego',
                'state' => 'CA',
                'image_url' => $img('1512917774080-9991f1c4c750'),
                'year_built' => 2023,
                'is_featured' => false,
            ],
            [
                'title' => 'Coastal Whitewashed Villa',
                'description' => 'Breezy and bright, this whitewashed coastal villa captures the sea air through shuttered doors and shaded loggias. A saltwater pool and outdoor kitchen invite slow, sunlit afternoons.',
                'type' => PropertyType::Villa,
                'status' => ListingStatus::ForSale,
                'price' => 1690000,
                'bedrooms' => 4,
                'bathrooms' => 4,
                'area' => 3600,
                'address' => '3 Seabreeze Cove',
                'city' => 'Santa Barbara',
                'state' => 'CA',
                'image_url' => $img('1580587771525-78b9dba3b914'),
                'year_built' => 2017,
                'is_featured' => false,
            ],
            [
                'title' => 'Garden-Level Urban Apartment',
                'description' => 'A characterful garden-level apartment with a private patio. Herringbone floors, a restored fireplace and a bright open kitchen make this a charming city sanctuary.',
                'type' => PropertyType::Apartment,
                'status' => ListingStatus::ForRent,
                'price' => 2300,
                'bedrooms' => 1,
                'bathrooms' => 1,
                'area' => 780,
                'address' => '19 Linden Square, Garden',
                'city' => 'Boston',
                'state' => 'MA',
                'image_url' => $img('1493809842364-78817add7ffb'),
                'year_built' => 1911,
                'is_featured' => false,
            ],
        ];
    }
}
