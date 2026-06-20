<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    public function run(): void
    {
        if (Inquiry::query()->exists()) {
            return;
        }

        $samples = [
            [
                'name' => 'Daniel Whitfield',
                'email' => 'daniel.whitfield@example.com',
                'phone' => '+1 (415) 555-0182',
                'message' => 'Is the Skyline Glass Villa still available for a private viewing this weekend?',
            ],
            [
                'name' => 'Priya Nair',
                'email' => 'priya.nair@example.com',
                'phone' => '+1 (212) 555-0147',
                'message' => 'Could you share the monthly HOA fees for the riverside condo?',
            ],
            [
                'name' => 'Marcus Reed',
                'email' => 'marcus.reed@example.com',
                'phone' => null,
                'message' => 'I am relocating next month and would love a tour of the cedar cabin.',
            ],
        ];

        $properties = Property::query()->inRandomOrder()->limit(count($samples))->get();

        foreach ($samples as $index => $sample) {
            $sample['property_id'] = $properties->get($index)?->id;
            Inquiry::query()->create($sample);
        }
    }
}
