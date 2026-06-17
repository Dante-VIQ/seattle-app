<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CustomerController extends Controller
{

 use AuthorizesRequests;
    public function __construct(private CustomerService $customerService) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Customer::class);
        $customers = Customer::query()
            ->withCount('bookings')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->search($request->search);
            })
            ->orderBy('last_name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        $this->authorize('create', Customer::class);
        return view('admin.customers.create');
    }

    public function store(StoreCustomerRequest $request)
    {
        $customer = $this->customerService->createCustomer($request->validated());
        return redirect()->route('admin.customers.show', $customer)
                         ->with('success', 'Customer created.');
    }

    public function show(Customer $customer)
    {
        $this->authorize('view', $customer);
        $customer->load(['bookings' => function ($q) {
            $q->latest()->limit(10);
        }]);
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $this->authorize('update', $customer);
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $this->customerService->updateCustomer($customer, $request->validated());
        return redirect()->route('admin.customers.show', $customer)
                         ->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        $this->authorize('delete', $customer);
        $this->customerService->deleteCustomer($customer);
        return redirect()->route('admin.customers.index')
                         ->with('success', 'Customer removed.');
    }
}