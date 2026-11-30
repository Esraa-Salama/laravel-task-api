<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection(Category::query()->withCount('books')->orderBy('name')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $category = Category::create($request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]));

        return CategoryResource::make($category)->response()->setStatusCode(201);
    }

    public function show(Category $category): CategoryResource
    {
        return CategoryResource::make($category->loadCount('books'));
    }

    public function update(Request $request, Category $category): CategoryResource
    {
        $category->update($request->validate([
            'name' => [...($request->isMethod('patch') ? ['sometimes'] : ['required']), 'required', 'string', 'max:255', 'unique:categories,name,'.$category->id],
            'description' => [...($request->isMethod('patch') ? ['sometimes'] : []), 'nullable', 'string', 'max:5000'],
        ]));

        return CategoryResource::make($category);
    }

    public function destroy(Category $category): JsonResponse
    {
        if ($category->books()->exists()) {
            return response()->json(['message' => 'This category cannot be deleted while it contains books.'], 409);
        }

        $category->delete();

        return response()->json(['message' => 'Category deleted successfully.']);
    }
}
