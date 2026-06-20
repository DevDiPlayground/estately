<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\InquiryService;
use Illuminate\Contracts\View\View;

class InquiryController extends Controller
{
    public function __construct(
        private readonly InquiryService $inquiryService,
    ) {
    }

    public function index(): View
    {
        return view('dashboard.inquiries', [
            'inquiries' => $this->inquiryService->paginate(),
        ]);
    }
}
