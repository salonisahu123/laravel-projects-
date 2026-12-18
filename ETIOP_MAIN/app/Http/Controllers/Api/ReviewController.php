<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    
public function getByShop($shop_id)
{
    $reviews = Review::with('user')
        ->where('shop_id', $shop_id)
        ->latest()
        ->get();

    $totalReviews = Review::where('shop_id', $shop_id)->count();

    $averageRating = Review::where('shop_id', $shop_id)
        ->avg('rating_star');

    // Rating wise count
    $fiveStar = Review::where('shop_id', $shop_id)
        ->where('rating_star', 5)
        ->count();

    $fourStar = Review::where('shop_id', $shop_id)
        ->where('rating_star', 4)
        ->count();

    $threeStar = Review::where('shop_id', $shop_id)
        ->where('rating_star', 3)
        ->count();

    $twoStar = Review::where('shop_id', $shop_id)
        ->where('rating_star', 2)
        ->count();

    $oneStar = Review::where('shop_id', $shop_id)
        ->where('rating_star', 1)
        ->count();

    return response()->json([
        'status' => true,
        'shop_id' => (int)$shop_id,

        'summary' => [
            'total_reviews' => $totalReviews,
            'average_rating' => round($averageRating, 1),
            'five_star' => $fiveStar,
            'four_star' => $fourStar,
            'three_star' => $threeStar,
            'two_star' => $twoStar,
            'one_star' => $oneStar,
        ],

        'data' => $reviews
    ]);
}



    // Store Review
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'user_id' => 'required|exists:users,id',

            'shop_id' => 'required|exists:shops,id',

            'review_description' => 'nullable|string',

            'rating_star' => 'required|integer|min:1|max:5'

        ]);

        if ($validator->fails()) {

            return response()->json([

                'status' => false,

                'errors' => $validator->errors()

            ],422);
        }

        $review = Review::create([

            'user_id' => $request->user_id,

            'shop_id' => $request->shop_id,

            'review_description' => $request->review_description,

            'rating_star' => $request->rating_star

        ]);

        return response()->json([

            'status'=>true,

            'message'=>'Review added successfully.',

            'data'=>$review

        ]);
    }


}