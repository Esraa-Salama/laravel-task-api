<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $books = Book::query()->with('category')
            ->when($filters['search'] ?? null, fn ($query, $title) => $query->where('title', 'like', '%'.$title.'%'))
            ->when($filters['category_id'] ?? null, fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->orderBy('title')
            ->paginate($filters['per_page'] ?? 10)
            ->withQueryString();

        return BookResource::collection($books);
    }

    public function store(Request $request): JsonResponse
    {
        $book = Book::create($this->validated($request));

        return BookResource::make($book->load('category'))->response()->setStatusCode(201);
    }

    public function show(Book $book): BookResource
    {
        return BookResource::make($book->load('category'));
    }

    public function update(Request $request, Book $book): BookResource
    {
        $book->update($this->validated($request));

        return BookResource::make($book->load('category'));
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json(['message' => 'Book deleted successfully.']);
    }

    private function validated(Request $request): array
    {
        $required = $request->isMethod('patch') ? ['sometimes', 'required'] : ['required'];

        return $request->validate([
            'title' => [...$required, 'string', 'max:255'],
            'author' => [...$required, 'string', 'max:255'],
            'price' => [...$required, 'numeric', 'min:0', 'max:99999999.99'],
            'category_id' => [...$required, 'integer', 'exists:categories,id'],
        ]);
    }
}
