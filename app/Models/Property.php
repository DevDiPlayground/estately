<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ListingStatus;
use App\Enums\PropertyType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    /** @use HasFactory<\Database\Factories\PropertyFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'type',
        'status',
        'price',
        'bedrooms',
        'bathrooms',
        'area',
        'address',
        'city',
        'state',
        'image_url',
        'year_built',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'type' => PropertyType::class,
            'status' => ListingStatus::class,
            'price' => 'decimal:2',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'area' => 'integer',
            'year_built' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Inquiry, $this>
     */
    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
