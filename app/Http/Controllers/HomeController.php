<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\PropertyService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly PropertyService $propertyService,
    ) {
    }

    public function index(): View
    {
        return view('home', [
            'featured' => $this->propertyService->featured(3),
            'cities' => $this->propertyService->cities(),
            'totalListings' => $this->propertyService->total(),
        ]);
    }
}
