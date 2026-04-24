<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Marker;

class MarkerController extends Controller
{
    public function index()
    {
        try {
            return response()->json([
                'status' => true,
                'message' => 'Markers fetched successfully',
                'data' => Marker::latest()->get()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'label' => 'required|string|max:255'
        ]);

        try {
            $marker = Marker::storeMarker($request->only(['latitude','longitude','label']));

            return response()->json([
                'status' => true,
                'message' => 'Marker created successfully',
                'data' => $marker
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to create marker'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $marker = Marker::find($id);

            if (!$marker) {
                return response()->json([
                    'status' => false,
                    'message' => 'Marker not found'
                ], 404);
            }

            $marker->delete();

            return response()->json([
                'status' => true,
                'message' => 'Marker deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete marker'
            ], 500);
        }
    }
}