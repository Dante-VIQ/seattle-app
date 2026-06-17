<?php

// app/Services/ServiceManagementService.php
namespace App\Services;

use App\Models\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ServiceManagementService
{
    public function createService(array $data, ?UploadedFile $image = null): Service
    {
        return DB::transaction(function () use ($data, $image) {
            $data['is_active'] = $data['is_active'] ?? true;
            $data['display_order'] = $data['display_order'] ?? 0;

            if ($image) {
                $data['image'] = $image->store('services', 'public');
            }

            return Service::create($data);
        });
    }

    public function updateService(Service $service, array $data, ?UploadedFile $image = null): Service
    {
        return DB::transaction(function () use ($service, $data, $image) {
            if ($image) {
                // Delete old image if exists
                if ($service->image) {
                    Storage::disk('public')->delete($service->image);
                }
                $data['image'] = $image->store('services', 'public');
            }

            $service->update($data);
            return $service->fresh();
        });
    }

    public function deleteService(Service $service): void
    {
        DB::transaction(function () use ($service) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $service->delete();
        });
    }
}