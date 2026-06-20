<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Attributes\Validation\Email;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Data;

class InquiryData extends Data
{
    public function __construct(
        #[Max(120)]
        public string $name,
        #[Email, Max(180)]
        public string $email,
        #[Max(5000)]
        public string $message,
        #[Nullable, Max(40)]
        public ?string $phone = null,
        public ?int $property_id = null,
    ) {
    }
}
