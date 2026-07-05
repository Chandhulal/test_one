<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BusinessService;
use PHPUnit\Event\Test\Failed;

class BusinessController extends Controller
{
    protected BusinessService $businessService;

    public function __construct(BusinessService $businessService)
    {
        $this->businessService = $businessService;
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $business = $this->businessService->createBusiness($validatedData);

        if (!$business) {
            return response()->json(['message' => 'Failed to create business'], 500);
        }
        return response()->json(['message' => 'Business created successfully'], 201);        
    }

    public function getBusiness(Request $request)
    {
        $businesses = $this->businessService->getAllBusinesses($request);

        return response()->json($businesses);
    }

    public function updateBusiness(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'required|integer|exists:businesses,id',
            'name' => 'sometimes|required|string|max:255',
            'owner_name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'phone' => 'sometimes|required|string|max:20',
            'address' => 'sometimes|required|string',
            'city' => 'sometimes|required|string|max:100',
            'category' => 'sometimes|required|string|max:100',
            'status' => 'sometimes|required|in:active,inactive',
        ]);

        $business = $this->businessService->updateBusiness($validatedData);

        if (!$business) {
            return response()->json(['message' => 'Failed to update business'], 500);
        }
        return response()->json(['message' => 'Business updated successfully'], 200);
    }

    public function deleteBusiness(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'required|integer|exists:businesses,id',
        ]);

        $business = $this->businessService->deleteBusiness($validatedData['id']);

        if (!$business) {
            return response()->json(['message' => 'Failed to delete business'], 500);
        }
        return response()->json(['message' => 'Business deleted successfully'], 200);
    }
}
