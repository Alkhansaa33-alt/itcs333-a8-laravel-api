<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // TODO: implement the five REST actions per the README contract.

    public function index()
    {
        return response()->json(['error' => 'not implemented'], 501);
    }

    public function store(Request $request)
    {
        return response()->json(['error' => 'not implemented'], 501);
    }

    public function show(string $id)
    {
        return response()->json(['error' => 'not implemented'], 501);
    }

    public function update(Request $request, string $id)
    {
        return response()->json(['error' => 'not implemented'], 501);
    }

    public function destroy(string $id)
    {
        return response()->json(['error' => 'not implemented'], 501);
    }
}
