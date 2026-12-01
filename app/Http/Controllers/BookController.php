<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Book::with('category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        $books = $query->orderByDesc('id')->get();

        return response()->json([
            'data' => $books,
        ], 200);
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = Book::create($request->validated());
        $book->load('category');

        return response()->json([
            'message' => 'Libro creado correctamente.',
            'data' => $book,
        ], 201);
    }

    public function update(UpdateBookRequest $request, int $id): JsonResponse
    {
        $book = Book::find($id);

        if (! $book) {
            return response()->json([
                'message' => 'El libro solicitado no existe.',
            ], 404);
        }

        $book->update($request->validated());
        $book->load('category');

        return response()->json([
            'message' => 'Libro actualizado correctamente.',
            'data' => $book,
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $book = Book::find($id);

        if (! $book) {
            return response()->json([
                'message' => 'El libro solicitado no existe.',
            ], 404);
        }

        $book->delete();

        return response()->json([
            'message' => 'Libro eliminado correctamente.',
        ], 200);
    }
}