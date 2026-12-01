<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCategoryRequest;

class CategoryController extends Controller
{
   // public function store(Request $request): JsonResponse
   // {
   //     $validated = $request->validate([
   //         'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
   //     ]);

   //     $category = Category::create($validated);

   //     return response()->json([
   //         'message' => 'Categoría creada correctamente.',
   //         'data' => $category,
   //     ], 201);
   // }
    
    public function store(StoreCategoryRequest $request): JsonResponse
    {
    $category = Category::create($request->validated());

    return response()->json([
        'message' => 'Categoría creada correctamente.',
        'data' => $category,
    ], 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $category = Category::find($id);

        if (! $category) {
            return response()->json([
                'message' => 'La categoría solicitada no existe.',
            ], 404);
        }

        if ($category->books()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar la categoría porque tiene libros asociados.',
            ], 409);
        }

        $category->delete();

        return response()->json([
            'message' => 'Categoría eliminada correctamente.',
        ], 200);
    }
}