<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        try {
            $categories = Category::where('is_active', true)
                ->with('classes')
                ->get()
                ->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'description' => $category->description,
                        'image' => $category->image ? asset('storage/' . $category->image) : null,
                        'classes_count' => $category->classes->count(),
                        'created_at' => $category->created_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Categories retrieved successfully',
                'data' => $categories
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($slug)
    {
        try {
            $category = Category::where('slug', $slug)
                ->where('is_active', true)
                ->with(['classes' => function ($query) {
                    $query->where('status', 'published')
                          ->orderBy('start_date', 'asc');
                }])
                ->first();

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Category not found'
                ], 404);
            }

            $data = [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'image' => $category->image ? asset('storage/' . $category->image) : null,
                'classes' => $category->classes->map(function ($class) {
                    return [
                        'id' => $class->id,
                        'title' => $class->title,
                        'slug' => $class->slug,
                        'description' => $class->description,
                        'image' => $class->image ? asset('storage/' . $class->image) : null,
                        'price' => $class->price,
                        'discount_price' => $class->discount_price,
                        'final_price' => $class->final_price,
                        'discount_percentage' => $class->discount_percentage,
                        'type' => $class->type,
                        'duration_hours' => $class->duration_hours,
                        'max_participants' => $class->max_participants,
                        'current_participants' => $class->current_participants,
                        'start_date' => $class->start_date,
                        'end_date' => $class->end_date,
                        'registration_deadline' => $class->registration_deadline,
                        'location' => $class->location,
                    ];
                }),
                'created_at' => $category->created_at,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Category retrieved successfully',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve category',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
