<?php

namespace App\Policies;

use App\Models\ServiceArea;
use App\Models\User;

class ServiceAreaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view service areas');
    }

    public function view(User $user, ServiceArea $serviceArea): bool
    {
        return $user->can('view service areas');
    }

    public function create(User $user): bool
    {
        return $user->can('create service areas');
    }

    public function update(User $user, ServiceArea $serviceArea): bool
    {
        return $user->can('edit service areas');
    }

    public function delete(User $user, ServiceArea $serviceArea): bool
    {
        return $user->can('delete service areas');
    }
}