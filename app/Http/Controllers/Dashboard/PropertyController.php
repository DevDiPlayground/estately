<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dashboard;

use App\Data\PropertyData;
use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\PropertyService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PropertyController extends Controller
{
    public function __construct(
        private readonly PropertyService $propertyService,
    ) {
    }

    public function create(): View
    {
        return view('dashboard.properties.create');
    }

    public function store(PropertyData $data): RedirectResponse
    {
        $property = $this->propertyService->create($data);

        return redirect()
            ->route('dashboard.index')
            ->with('status', "“{$property->title}” has been published.");
    }

    public function edit(Property $property): View
    {
        return view('dashboard.properties.edit', [
            'property' => $property,
            'data' => PropertyData::fromModel($property),
        ]);
    }

    public function update(PropertyData $data, Property $property): RedirectResponse
    {
        $this->propertyService->update($property, $data);

        return redirect()
            ->route('dashboard.index')
            ->with('status', "“{$property->title}” has been updated.");
    }

    public function destroy(Property $property): RedirectResponse
    {
        $title = $property->title;
        $this->propertyService->delete($property);

        return redirect()
            ->route('dashboard.index')
            ->with('status', "“{$title}” has been removed.");
    }
}
