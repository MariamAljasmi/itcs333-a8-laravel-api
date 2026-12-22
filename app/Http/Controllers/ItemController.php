<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Item::all(),
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $item = Item::create($validated);

        return response()->json([
            'data' => $item,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $item = Item::findOrFail($id);

        return response()->json([
            'data' => $item,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
        ]);

        $item->update($validated);

        return response()->json([
            'data' => $item->fresh(),
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json([
            'message' => 'Deleted',
        ], 200);
    }
}