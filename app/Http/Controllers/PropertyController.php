<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Data\PropertyFilterData;
use App\Services\PropertyService;
use Illuminate\Contracts\View\View;

class PropertyController extends Controller
{
    public function __construct(
        private readonly PropertyService $propertyService,
    ) {
    }

    public function index(PropertyFilterData $filter): View
    {
        return view('properties.index', [
            'properties' => $this->propertyService->browse($filter),
            'cities' => $this->propertyService->cities(),
            'filter' => $filter,
        ]);
    }

    public function show(string $property): View
    {
        $model = $this->propertyService->findBySlugOrFail($property);

        return view('properties.show', [
            'property' => $model,
        ]);
    }
}
