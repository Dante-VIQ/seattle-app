<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Service;
use App\Services\ServiceManagementService;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ServiceController extends Controller
{
    use AuthorizesRequests;
    public function __construct(private ServiceManagementService $serviceService) {}

    public function index()
    {
        $this->authorize('viewAny', Service::class);
        $services = Service::ordered()->paginate(15);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $this->authorize('create', Service::class);
        return view('admin.services.create');
    }

    public function store(StoreServiceRequest $request)
    {
        $service = $this->serviceService->createService(
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('admin.services.index')
                         ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        $this->authorize('update', $service);
        return view('admin.services.edit', compact('service'));
    }

    public function update(UpdateServiceRequest $request, Service $service)
    {
        $this->serviceService->updateService(
            $service,
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('admin.services.index')
                         ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $this->authorize('delete', $service);
        $this->serviceService->deleteService($service);

        return redirect()->route('admin.services.index')
                         ->with('success', 'Service deleted.');
    }
}