<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Data\InquiryData;
use App\Services\InquiryService;
use Illuminate\Http\RedirectResponse;

class InquiryController extends Controller
{
    public function __construct(
        private readonly InquiryService $inquiryService,
    ) {
    }

    public function store(InquiryData $data): RedirectResponse
    {
        $this->inquiryService->submit($data);

        return back()->with('status', 'Thanks! Your inquiry has been sent — our team will be in touch shortly.');
    }
}
