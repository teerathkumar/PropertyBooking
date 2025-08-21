<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Bookings", description="Booking management endpoints")
 */
class BookingController extends Controller
{
    public function __construct(private BookingService $bookingService)
    {
    }

    /**
     * @OA\Get(path="/bookings", tags={"Bookings"}, summary="Get all bookings (admin)", security={{"bearerAuth":{}}}, 
     *     @OA\Response(response=200, description="Bookings retrieved"))
     */
    public function index(Request $request): JsonResponse
    {
        $bookings = $this->bookingService->getAllBookings();
        
        return response()->json($bookings);
    }

    /**
     * @OA\Get(path="/bookings/user", tags={"Bookings"}, summary="Get user bookings", security={{"bearerAuth":{}}}, 
     *     @OA\Response(response=200, description="User bookings retrieved"))
     */
    public function userBookings(Request $request): JsonResponse
    {
        $bookings = $this->bookingService->getUserBookings($request->user());
        
        return response()->json($bookings);
    }

    /**
     * @OA\Post(path="/bookings", tags={"Bookings"}, summary="Create booking", security={{"bearerAuth":{}}}, 
     *     @OA\RequestBody(required=true, 
     *         @OA\JsonContent(required={"property_id","start_date","end_date"},
     *             @OA\Property(property="property_id", type="integer", example=1),
     *             @OA\Property(property="start_date", type="string", format="date", example="2024-12-25"),
     *             @OA\Property(property="end_date", type="string", format="date", example="2024-12-31")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Booking created"))
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        try {
            $booking = $this->bookingService->createBooking($request->all(), $request->user());
            
            return response()->json($booking, 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * @OA\Put(path="/bookings/{id}/status", tags={"Bookings"}, summary="Update booking status (admin)", security={{"bearerAuth":{}}}, 
     *     @OA\Parameter(name="id", in="path", required=true, description="Booking ID", @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, 
     *         @OA\JsonContent(required={"status"},
     *             @OA\Property(property="status", type="string", enum={"pending","confirmed","cancelled","completed"}, example="confirmed")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Status updated"))
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $booking = $this->bookingService->updateBookingStatus($id, $request->status);
        
        return response()->json($booking);
    }
}

