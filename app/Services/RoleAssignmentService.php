<?php

namespace App\Services;

use App\Models\User;

class RoleAssignmentService
{
    public function assign(User $user): void
    {
        $email = strtolower($user->email);

        $masterEmails = array_map('strtolower', config('app.master_emails'));
        $engineerEmails = array_map('strtolower', config('app.engineer_emails'));

        if (in_array($email, $masterEmails, true)) {
            $user->syncRoles(['master']);
            return;
        }

        if (in_array($email, $engineerEmails, true)) {
            $user->syncRoles(['engineer']);
            return;
        }

        $user->syncRoles(['user']);
    }
}