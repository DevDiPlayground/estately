<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\InquiryService;
use App\Services\PropertyService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly PropertyService $propertyService,
        private readonly InquiryService $inquiryService,
    ) {
    }

    public function index(): View
    {
        return view('dashboard.index', [
            'properties' => $this->propertyService->paginateForDashboard(),
            'totalProperties' => $this->propertyService->total(),
            'totalInquiries' => $this->inquiryService->total(),
        ]);
    }
}
