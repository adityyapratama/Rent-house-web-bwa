<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Listing;



class ListingController extends Controller
{
    public function index():JsonResponse
    {
        $listings=Listing::withCount('transactions')->orderBy('transactions_count','desc')->paginate();

        return response()->json(
            [
                'success' => true,
                'message' => 'List of listing',
                'data' => $listings,
            ],
            200
        );
    }


    public function show(Listing $listing):JsonResponse
    {
        return response()->json([
            'success' => true,
                'message' => 'get detail listing',
                'data' => $listing,
        ]

    );
        
    }
}
