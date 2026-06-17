<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use App\Models\Customer;
use App\Services\BookingService;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BookingController extends Controller
{
     use AuthorizesRequests;
     
    public function __construct(private BookingService $bookingService) {}

    public function index()
    {
        $this->authorize('viewAny', Booking::class);
        $bookings = Booking::with('customer')->latest()->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $this->authorize('create', Booking::class);
        $customers = Customer::orderBy('last_name')->get();
        return view('admin.bookings.create', compact('customers'));
    }

    public function store(StoreBookingRequest $request)
    {
        $booking = $this->bookingService->createBooking($request->validated());
        return redirect()->route('admin.bookings.index')
                         ->with('success', 'Booking ' . $booking->booking_reference . ' created.');
    }

    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);
        $booking->load('customer');
        return view('admin.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $this->authorize('update', $booking);
        $customers = Customer::orderBy('last_name')->get();
        return view('admin.bookings.edit', compact('booking', 'customers'));
    }

    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        $this->bookingService->updateBooking($booking, $request->validated());
        return redirect()->route('admin.bookings.index')
                         ->with('success', 'Booking updated.');
    }

    public function destroy(Booking $booking)
    {
        $this->authorize('delete', $booking);
        $this->bookingService->deleteBooking($booking);
        return redirect()->route('admin.bookings.index')
                         ->with('success', 'Booking deleted.');
    }
}