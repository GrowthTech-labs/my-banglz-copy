<?php

namespace App\Http\Controllers;

use App\Http\Controllers\admin\BangleSize;
use App\Models\BangleBoxColor;
use App\Models\BangleBoxSize;
use App\Models\BoxSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BanglzBox extends Controller
{
   public function index()
{
    // Unique sizes (one row per size) ordered numerically small -> large
    $sizes = BangleBoxSize::selectRaw('MIN(id) as id, size')
        ->groupBy('size')
        ->orderByRaw('CAST(size AS DECIMAL(8,2)) ASC')
        ->get();

    // Box sizes ordered small -> large (assumes size field is numeric or integer)
    $boxSize = BoxSize::orderByRaw('CAST(size AS DECIMAL(8,2)) ASC')->get();

    return view('pages.banglz-box', compact('sizes', 'boxSize'));
}


public function getColors($id)
{
    try {
        $bangleBoxColors = BangleBoxColor::where('bangle_box_size_id', $id)->get();

        if ($bangleBoxColors->isEmpty()) {
            return response()->json([
                'message' => 'This size is not available',
                'error'   => 'This size is not available'
            ], 404);
        }

        return response()->json($bangleBoxColors);
    } catch (\Exception $e) {
        Log::error('GetColors Error: ' . $e->getMessage());

        return response()->json([
            'message' => 'Server error while fetching colors'
        ], 500);
    }
}


}
