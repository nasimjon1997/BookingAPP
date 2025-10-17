<?php

namespace App\Http\Controllers;

use App\DTO\BookingDTO;
use App\Http\Requests\CreateBookingRequest;
use App\Services\BookingService;
use Exception;
use Inertia\Inertia;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {
        $services = $this->bookingService->getAllServicesGrouped();
        return Inertia::render('Bookings/Index', ['services' => $services]);
    }

    public function getSlots(Request $request)
    {
        $request->validate(['service_id' => 'required|integer', 'date' => 'required|date']);
        $slots = $this->bookingService->getAvailableSlots($request->service_id, $request->date);
        return response()->json(['slots' => $slots]);
    }

    public function store(CreateBookingRequest $request)
    {
        try {
            $dto = new BookingDTO($request->validated());
            $this->bookingService->createBooking($dto);
            return response()->json(['success' => true]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
    public function getServices()
    {
        $services = $this->bookingService->getAllServicesGrouped();
        return response()->json(['data' => $services]);
    }
}
