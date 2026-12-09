<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    private const RULES = [
        'name' => ['required', 'string', 'max:255'],
        'price' => ['required', 'numeric', 'min:0'],
        'stock' => ['sometimes', 'required', 'integer', 'min:0'],
    ];

    public function index(): JsonResponse
    {
        $items = Item::orderBy('id')->get();

        return response()->json(['data' => $items]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(self::RULES);
        $item = Item::create($data);

        return response()->json(['data' => $item->refresh()], 201);
    }

    public function show(Item $item): JsonResponse
    {
        return response()->json(['data' => $item]);
    }

    public function update(Request $request, Item $item): JsonResponse
    {
        $data = $request->validate(self::RULES);
        $item->update($data);

        return response()->json(['data' => $item->refresh()]);
    }

    public function destroy(Item $item): JsonResponse
    {
        $item->delete();

        return response()->json(['message' => 'Item deleted.']);
    }
}
/