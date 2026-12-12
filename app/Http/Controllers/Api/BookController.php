<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
  {
    $query = Book::query()->with('category');

    if ($request->filled('search')) {
        $search = $request->input('search');

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('author', 'like', "%{$search}%")
              ->orWhereHas('category', function ($catQuery) use ($search) {
                  $catQuery->where('name_ar', 'like', "%{$search}%")
                           ->orWhere('name_en', 'like', "%{$search}%");
              });
        });
    }

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->boolean('available_only')) {
        $query->where('quantity', '>', 0);
    }

    $books = $query->latest()->paginate(10);

    return response()->json([
        'status' => true,
        'message' => 'Books retrieved successfully',
        'data' => $books,
    ], 200);
  }

  public function show(Book $book)
  {
    $book->load('category');
    return response()->json([
        'status' => true,
        'message' => 'Book retrieved successfully',
        'data' => $book,
    ], 200);
  }


  public function store(Request $request){
    $validatedData=$request->validate([
        'category_id' => 'required|exists:categories,id',
        'quantity' => 'required|integer|min:0',
        'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'title' => 'required|string|max:255|unique:books,title',
        'author' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',

    ]);

    if ($request->hasFile('cover_image')){
        $validatedData['cover_image'] = $request->file('cover_image')->store('books', 'public');
    }

    $book = Book::create($validatedData);
    $book->load('category');

    return response()->json([
        'status' => true,
        'message' => 'Book created successfully',
        'data' => $book,
    ], 201);

  }



  public function update(Request $request, Book $book){
    $validatedData=$request->validate([
        'category_id' => 'sometimes|required|exists:categories,id',
        'quantity' => 'sometimes|required|integer|min:0',
        'cover_image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'title' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('books', 'title')->ignore($book->id)],
        'author' => 'sometimes|required|string|max:255',
        'description' => 'sometimes|nullable|string',
        'price' => 'sometimes|required|numeric|min:0',
    ]);

    if ($request->hasFile('cover_image')){

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        $validatedData['cover_image'] = $request->file('cover_image')->store('books', 'public');
    }

    $book->update($validatedData);
    $book=$book->fresh()->load('category');

    return response()->json([
        'status' => true,
        'message' => 'Book updated successfully',
        'data' => $book,
    ], 200);
  }


  public function destroy(Book $book){
   
    $book->delete();

    return response()->json([
        'status' => true,
        'message' => 'Book deleted successfully',
    ], 200);
  }
 




}