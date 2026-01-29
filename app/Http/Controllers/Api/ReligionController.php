<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Religion;
use Illuminate\Http\Request;

class ReligionController extends Controller
{
    
    public function index()
    {
        $religions = Religion::get();
        return response()->json($religions);
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $religion = Religion::create([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'Religion created successfully',
            'data' => $religion
        ], 201);
    }

    
    public function show($id)
    {
        $religion = Religion::findOrFail($id);
        return response()->json($religion);
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $religion = Religion::findOrFail($id);
        $religion->update([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'Religion updated successfully',
            'data' => $religion
        ]);
    }

    
    public function destroy($id)
    {
        $religion = Religion::findOrFail($id);
        $religion->delete();

        return response()->json([
            'message' => 'Religion deleted successfully'
        ]);
    }
}
