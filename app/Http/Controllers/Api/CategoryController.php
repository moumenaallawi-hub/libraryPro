<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\Category;
class CategoryController extends Controller
{

public function index(Request $request)
{
    $query = Category::query()->withCount('books')->when($request->filled('search'), function ($query) use ($request) 
   {
    {
       $query->where('name_ar', 'like', '%' . $request->search . '%')
       ->orWhere('name_en', 'like', '%' . $request->search . '%');
    }
    });

    return response()->json([
    'status' => true,
    'message' => 'success',
    'data' => $query ->orderBy('id')->get()
    ],200);
}


public function store(Request $request)
{
    $validatedData = $request->validate([
        'name_ar' => 'required|string|max:255|unique:categories,name_ar',
        'name_en' => 'required|string|max:255|unique:categories,name_en',
            
        ]);


        $category = Category::create($validatedData);

        return response()->json([
        'status' => true,
        'message' => 'Category created successfully',
        'data' => $category
        ], 201);
}


public function update(Request $request, Category $category)
{

    $validatedData = $request->validate([
    'name_ar' => [
        'sometimes',
        'required',
        'string',
        'max:255',
        Rule::unique('categories','name_ar')->ignore($category->id)
        ],
    'name_en' => [
        'sometimes',
        'required',
        'string',
        'max:255',
        Rule::unique('categories','name_en')->ignore($category->id)
    ],
    ]);

    $category->update($validatedData);

    return response()->json([
    'status' => true,
    'message' => 'Category updated successfully',
    'data' => $category->fresh()
    ], 200);

}


public function destroy(Category $category)
{
    if ($category->books()->withTrashed()->exists()) {
        return response()->json([
        'status' => false,
        'message' => 'Cannot delete category with associated books'
        ], 409);
    }else {
        $category->delete();
    }
       return response()->json([
       'status' => true,
       'message' => 'Category deleted successfully'
    ], 200);    
}



}
