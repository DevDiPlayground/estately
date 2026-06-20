<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Data\PropertyFilterData;
use App\Models\Property;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PropertyRepositoryInterface
{
    /**
     * @return LengthAwarePaginator<int, Property>
     */
    public function paginateFiltered(PropertyFilterData $filter, int $perPage = 9): LengthAwarePaginator;

    /**
     * @return Collection<int, Property>
     */
    public function featured(int $limit = 3): Collection;

    /**
     * @return LengthAwarePaginator<int, Property>
     */
    public function paginateAll(int $perPage = 12): LengthAwarePaginator;

    public function findBySlug(string $slug): ?Property;

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes): Property;

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function update(Property $property, array $attributes): Property;

    public function delete(Property $property): void;

    /**
     * @return Collection<int, string>
     */
    public function distinctCities(): Collection;

    public function count(): int;
}
