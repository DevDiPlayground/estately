<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\PropertyData;
use App\Data\PropertyFilterData;
use App\Models\Property;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PropertyService
{
    public function __construct(
        private readonly PropertyRepositoryInterface $properties,
    ) {
    }

    /**
     * @return LengthAwarePaginator<int, Property>
     */
    public function browse(PropertyFilterData $filter): LengthAwarePaginator
    {
        return $this->properties->paginateFiltered($filter);
    }

    /**
     * @return Collection<int, Property>
     */
    public function featured(int $limit = 3): Collection
    {
        return $this->properties->featured($limit);
    }

    public function findBySlugOrFail(string $slug): Property
    {
        return $this->properties->findBySlug($slug)
            ?? throw new NotFoundHttpException("Property [{$slug}] not found.");
    }

    /**
     * @return LengthAwarePaginator<int, Property>
     */
    public function paginateForDashboard(): LengthAwarePaginator
    {
        return $this->properties->paginateAll();
    }

    public function create(PropertyData $data): Property
    {
        $attributes = $data->toArray();
        $attributes['slug'] = $this->uniqueSlug($data->title);

        return $this->properties->create($attributes);
    }

    public function update(Property $property, PropertyData $data): Property
    {
        $attributes = $data->toArray();

        if ($data->title !== $property->title) {
            $attributes['slug'] = $this->uniqueSlug($data->title, $property->id);
        }

        return $this->properties->update($property, $attributes);
    }

    public function delete(Property $property): void
    {
        $this->properties->delete($property);
    }

    /**
     * @return Collection<int, string>
     */
    public function cities(): Collection
    {
        return $this->properties->distinctCities();
    }

    public function total(): int
    {
        return $this->properties->count();
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 2;

        while ($this->slugTaken($slug, $ignoreId)) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    private function slugTaken(string $slug, ?int $ignoreId): bool
    {
        $existing = $this->properties->findBySlug($slug);

        return $existing !== null && $existing->id !== $ignoreId;
    }
}
