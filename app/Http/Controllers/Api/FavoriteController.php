<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $favoriteBooks = $user->favoriteBooks()->
        with('category')->
        orderByPivot('created_at', 'desc')
        ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Favorite books retrieved successfully',
            'data' => $favoriteBooks,
        ], 200);
    }


    public function store(Request $request, Book $book)
    {
        $user = $request->user();
        $user->favoriteBooks()->syncWithoutDetaching([$book->id]);

        return response()->json([
            'status' => true,
            'message' => 'Book added to favorites successfully',
            'data' => $book,
        ], 200);
    }


    public function destroy(Request $request, Book $book)
    {
        $user = $request->user();
        $detached = $user->favoriteBooks()->detach($book->id);

        if(!$detached) {
            return response()->json([
                'status' => false,
                'message' => 'Book not found in favorites',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Book removed from favorites successfully',
            'data' => $book,
        ], 200);
    }
}
