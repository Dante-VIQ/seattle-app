<?php

namespace App\Services;

use App\Models\ServiceArea;
use Illuminate\Support\Facades\DB;

class ServiceAreaService
{
    public function createArea(array $data): ServiceArea
    {
        return DB::transaction(fn() => ServiceArea::create([
            'name'         => $data['name'],
            'slug'         => $data['slug'] ?? null,
            'description'  => $data['description'] ?? null,
            'is_active'    => $data['is_active'] ?? true,
            'display_order'=> $data['display_order'] ?? 0,
        ]));
    }

    public function updateArea(ServiceArea $area, array $data): ServiceArea
    {
        return DB::transaction(function () use ($area, $data) {
            $area->update($data);
            return $area->fresh();
        });
    }

    public function deleteArea(ServiceArea $area): void
    {
        $area->delete();
    }
}
