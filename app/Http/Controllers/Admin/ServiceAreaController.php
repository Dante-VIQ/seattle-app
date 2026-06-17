<?php

// app/Http/Controllers/Admin/ServiceAreaController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceAreaRequest;
use App\Http\Requests\UpdateServiceAreaRequest;
use App\Models\ServiceArea;
use App\Services\ServiceAreaService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ServiceAreaController extends Controller
{

    use AuthorizesRequests;
    public function __construct(private ServiceAreaService $areaService) {}

    public function index()
    {
        $this->authorize('viewAny', ServiceArea::class);
        $areas = ServiceArea::ordered()->paginate(15);
        return view('admin.service-areas.index', compact('areas'));
    }

    public function create()
    {
        $this->authorize('create', ServiceArea::class);
        return view('admin.service-areas.create');
    }

    public function store(StoreServiceAreaRequest $request)
    {
        $this->areaService->createArea($request->validated());
        return redirect()->route('admin.service-areas.index')
                         ->with('success', 'Service area created.');
    }

    public function edit(ServiceArea $serviceArea)
    {
        $this->authorize('update', $serviceArea);
        return view('admin.service-areas.edit', compact('serviceArea'));
    }

    public function update(UpdateServiceAreaRequest $request, ServiceArea $serviceArea)
    {
        $this->areaService->updateArea($serviceArea, $request->validated());
        return redirect()->route('admin.service-areas.index')
                         ->with('success', 'Service area updated.');
    }

    public function destroy(ServiceArea $serviceArea)
    {
        $this->authorize('delete', $serviceArea);
        $this->areaService->deleteArea($serviceArea);
        return redirect()->route('admin.service-areas.index')
                         ->with('success', 'Service area deleted.');
    }
}