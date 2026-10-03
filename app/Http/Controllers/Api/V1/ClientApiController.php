<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Client::latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('company_name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        $clients = $query->paginate($request->get('per_page', 20));

        return response()->json([
            'status' => 'success',
            'data'   => $clients,
        ]);
    }

    public function show(Client $client): JsonResponse
    {
        $client->load(['invoices', 'quotations', 'projects', 'maintenanceAssets']);

        return response()->json([
            'status' => 'success',
            'client' => $client,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $businessId = $user->business_id ?? 1;

        $validated = $request->validate([
            'name'         => 'required|string|max:191',
            'company_name' => 'nullable|string|max:191',
            'email'        => 'nullable|email|max:191',
            'phone'        => 'required|string|max:30',
            'gstin'        => 'nullable|string|max:20',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string|max:100',
            'state'        => 'nullable|string|max:100',
            'pincode'      => 'nullable|string|max:20',
        ]);

        $validated['business_id'] = $businessId;
        $validated['is_active'] = true;

        $client = Client::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => "Client '{$client->name}' created successfully.",
            'client'  => $client,
        ], 201);
    }
}
