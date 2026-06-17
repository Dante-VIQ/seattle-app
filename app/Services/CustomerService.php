<?php

// app/Services/CustomerService.php
namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    public function createCustomer(array $data): Customer
    {
        return DB::transaction(fn() => Customer::create($data));
    }

    public function updateCustomer(Customer $customer, array $data): Customer
    {
        return DB::transaction(function () use ($customer, $data) {
            $customer->update($data);
            return $customer->fresh();
        });
    }

    public function deleteCustomer(Customer $customer): void
    {
        // Soft delete is fine; bookings will have customer_id set to null
        // if the FK is set to nullOnDelete, but we're doing a soft delete (DELETE query)
        // which will trigger the FK nullOnDelete? Actually, a soft delete executes a SQL DELETE,
        // so the foreign key constraint ON DELETE SET NULL will fire and set bookings.customer_id to null.
        // That's exactly what we want: bookings remain but lose the direct customer link.
        $customer->delete();
    }
}