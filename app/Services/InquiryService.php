<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\InquiryData;
use App\Models\Inquiry;
use App\Repositories\Contracts\InquiryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class InquiryService
{
    public function __construct(
        private readonly InquiryRepositoryInterface $inquiries,
    ) {
    }

    public function submit(InquiryData $data): Inquiry
    {
        return $this->inquiries->create($data->toArray());
    }

    /**
     * @return LengthAwarePaginator<int, Inquiry>
     */
    public function paginate(): LengthAwarePaginator
    {
        return $this->inquiries->paginateLatest();
    }

    public function total(): int
    {
        return $this->inquiries->count();
    }
}
