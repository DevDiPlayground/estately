<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Inquiry;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface InquiryRepositoryInterface
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes): Inquiry;

    /**
     * @return LengthAwarePaginator<int, Inquiry>
     */
    public function paginateLatest(int $perPage = 15): LengthAwarePaginator;

    public function count(): int;
}
