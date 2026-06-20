<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Inquiry;
use App\Repositories\Contracts\InquiryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentInquiryRepository implements InquiryRepositoryInterface
{
    public function create(array $attributes): Inquiry
    {
        return Inquiry::query()->create($attributes);
    }

    public function paginateLatest(int $perPage = 15): LengthAwarePaginator
    {
        return Inquiry::query()
            ->with('property')
            ->latest()
            ->paginate($perPage);
    }

    public function count(): int
    {
        return Inquiry::query()->count();
    }
}
