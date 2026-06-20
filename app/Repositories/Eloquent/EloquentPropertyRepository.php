<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Data\PropertyFilterData;
use App\Models\Property;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class EloquentPropertyRepository implements PropertyRepositoryInterface
{
    public function paginateFiltered(PropertyFilterData $filter, int $perPage = 9): LengthAwarePaginator
    {
        return $this->applyFilters($filter)
            ->paginate($perPage)
            ->withQueryString();
    }

    public function featured(int $limit = 3): Collection
    {
        return Property::query()
            ->where('is_featured', true)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function paginateAll(int $perPage = 12): LengthAwarePaginator
    {
        return Property::query()->latest()->paginate($perPage);
    }

    public function findBySlug(string $slug): ?Property
    {
        return Property::query()->where('slug', $slug)->first();
    }

    public function create(array $attributes): Property
    {
        return Property::query()->create($attributes);
    }

    public function update(Property $property, array $attributes): Property
    {
        $property->update($attributes);

        return $property->refresh();
    }

    public function delete(Property $property): void
    {
        $property->delete();
    }

    public function distinctCities(): Collection
    {
        return Property::query()
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');
    }

    public function count(): int
    {
        return Property::query()->count();
    }

    /**
     * @return Builder<Property>
     */
    protected function applyFilters(PropertyFilterData $filter): Builder
    {
        $query = Property::query();

        if ($search = $filter->value('search')) {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($type = $filter->value('type')) {
            $query->where('type', $type->value);
        }

        if ($status = $filter->value('status')) {
            $query->where('status', $status->value);
        }

        if ($city = $filter->value('city')) {
            $query->where('city', $city);
        }

        if (($minPrice = $filter->value('min_price')) !== null) {
            $query->where('price', '>=', $minPrice);
        }

        if (($maxPrice = $filter->value('max_price')) !== null) {
            $query->where('price', '<=', $maxPrice);
        }

        if (($bedrooms = $filter->value('bedrooms')) !== null) {
            $query->where('bedrooms', '>=', $bedrooms);
        }

        return $this->applySorting($query, $filter->value('sort'));
    }

    /**
     * @param  Builder<Property>  $query
     * @return Builder<Property>
     */
    protected function applySorting(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'area_desc' => $query->orderByDesc('area'),
            default => $query->latest(),
        };
    }
}
