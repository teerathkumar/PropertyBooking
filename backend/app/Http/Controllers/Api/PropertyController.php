<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PropertyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Properties", description="Property management endpoints")
 */
class PropertyController extends Controller
{
    public function __construct(private PropertyService $propertyService)
    {
    }

    /**
     * @OA\Get(path="/properties", tags={"Properties"}, summary="Get properties with filters", 
     *     @OA\Parameter(name="location", in="query", description="Filter by location", @OA\Schema(type="string")),
     *     @OA\Parameter(name="price", in="query", description="Filter by max price", @OA\Schema(type="number")),
     *     @OA\Response(response=200, description="Properties retrieved"))
     */
    public function index(Request $request): JsonResponse
    {
        $properties = $this->propertyService->getProperties($request->all());
        
        return response()->json($properties);
    }

    /**
     * @OA\Get(path="/properties/{id}", tags={"Properties"}, summary="Get property details", 
     *     @OA\Parameter(name="id", in="path", required=true, description="Property ID", @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Property details retrieved"))
     */
    public function show(int $id): JsonResponse
    {
        $property = $this->propertyService->getProperty($id);
        
        return response()->json($property);
    }

    /**
     * @OA\Post(path="/properties", tags={"Properties"}, summary="Create property", security={{"bearerAuth":{}}}, 
     *     @OA\RequestBody(required=true, 
     *         @OA\JsonContent(required={"title","description","price_per_night","location"},
     *             @OA\Property(property="title", type="string", example="Luxury Beach House"),
     *             @OA\Property(property="description", type="string", example="Beautiful beachfront property"),
     *             @OA\Property(property="price_per_night", type="number", example=150.00),
     *             @OA\Property(property="location", type="string", example="Miami Beach"),
     *             @OA\Property(property="amenities", type="array", @OA\Items(type="string"), example={"WiFi", "Pool"}),
     *             @OA\Property(property="images", type="array", @OA\Items(type="string"), example={"https://example.com/image1.jpg"})
     *         )
     *     ),
     *     @OA\Response(response=201, description="Property created"))
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'amenities' => 'array',
            'images' => 'array',
        ]);

        $property = $this->propertyService->createProperty($request->all());
        
        return response()->json($property, 201);
    }

    /**
     * @OA\Put(path="/properties/{id}", tags={"Properties"}, summary="Update property", security={{"bearerAuth":{}}}, 
     *     @OA\Parameter(name="id", in="path", required=true, description="Property ID", @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, 
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string", example="Updated Beach House"),
     *             @OA\Property(property="description", type="string", example="Updated description"),
     *             @OA\Property(property="price_per_night", type="number", example=175.00),
     *             @OA\Property(property="location", type="string", example="Miami Beach"),
     *             @OA\Property(property="amenities", type="array", @OA\Items(type="string")),
     *             @OA\Property(property="images", type="array", @OA\Items(type="string"))
     *         )
     *     ),
     *     @OA\Response(response=200, description="Property updated"))
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price_per_night' => 'sometimes|numeric|min:0',
            'location' => 'sometimes|string|max:255',
            'amenities' => 'sometimes|array',
            'images' => 'sometimes|array',
        ]);

        $property = $this->propertyService->updateProperty($id, $request->all());
        
        return response()->json($property);
    }

    /**
     * @OA\Delete(path="/properties/{id}", tags={"Properties"}, summary="Delete property", security={{"bearerAuth":{}}}, 
     *     @OA\Parameter(name="id", in="path", required=true, description="Property ID", @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Property deleted"))
     */
    public function destroy(int $id): JsonResponse
    {
        $this->propertyService->deleteProperty($id);
        
        return response()->json(['message' => 'Property deleted successfully']);
    }

    /**
     * @OA\Post(path="/properties/{id}/availability", tags={"Properties"}, summary="Add availability", security={{"bearerAuth":{}}}, 
     *     @OA\Parameter(name="id", in="path", required=true, description="Property ID", @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, 
     *         @OA\JsonContent(required={"start_date","end_date","price_per_night"},
     *             @OA\Property(property="start_date", type="string", format="date", example="2024-12-25"),
     *             @OA\Property(property="end_date", type="string", format="date", example="2024-12-31"),
     *             @OA\Property(property="price_per_night", type="number", example=200.00)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Availability added"))
     */
    public function addAvailability(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'price_per_night' => 'required|numeric|min:0',
        ]);

        $availability = $this->propertyService->addAvailability($id, $request->all());
        
        return response()->json($availability, 201);
    }
}

