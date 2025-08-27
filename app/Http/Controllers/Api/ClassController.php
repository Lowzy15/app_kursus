<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = ClassModel::with(['category', 'registrations'])
                ->where('status', 'published');

            // Filter by category
            if ($request->has('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            // Filter by type (online/offline/hybrid)
            if ($request->has('type')) {
                $query->where('type', $request->type);
            }

            // Filter by price range
            if ($request->has('min_price')) {
                $query->where('price', '>=', $request->min_price);
            }
            if ($request->has('max_price')) {
                $query->where('price', '<=', $request->max_price);
            }

            // Search by title
            if ($request->has('search')) {
                $query->where('title', 'like', '%' . $request->search . '%');
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'start_date');
            $sortOrder = $request->get('sort_order', 'asc');
            
            if (in_array($sortBy, ['start_date', 'price', 'created_at', 'title'])) {
                $query->orderBy($sortBy, $sortOrder);
            }

            // Pagination
            $perPage = min($request->get('per_page', 15), 50); // Max 50 per page
            $classes = $query->paginate($perPage);

            $data = $classes->map(function ($class) {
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
                    'available_slots' => $class->max_participants - $class->current_participants,
                    'start_date' => $class->start_date,
                    'end_date' => $class->end_date,
                    'registration_deadline' => $class->registration_deadline,
                    'location' => $class->location,
                    'category' => [
                        'id' => $class->category->id,
                        'name' => $class->category->name,
                        'slug' => $class->category->slug,
                    ],
                    'is_full' => $class->current_participants >= $class->max_participants,
                    'registration_open' => now() < $class->registration_deadline,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Classes retrieved successfully',
                'data' => $data,
                'meta' => [
                    'current_page' => $classes->currentPage(),
                    'last_page' => $classes->lastPage(),
                    'per_page' => $classes->perPage(),
                    'total' => $classes->total(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve classes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($slug)
    {
        try {
            $class = ClassModel::with(['category', 'registrations'])
                ->where('slug', $slug)
                ->where('status', 'published')
                ->first();

            if (!$class) {
                return response()->json([
                    'success' => false,
                    'message' => 'Class not found'
                ], 404);
            }

            $data = [
                'id' => $class->id,
                'title' => $class->title,
                'slug' => $class->slug,
                'description' => $class->description,
                'content' => $class->content,
                'image' => $class->image ? asset('storage/' . $class->image) : null,
                'price' => $class->price,
                'discount_price' => $class->discount_price,
                'final_price' => $class->final_price,
                'discount_percentage' => $class->discount_percentage,
                'type' => $class->type,
                'duration_hours' => $class->duration_hours,
                'max_participants' => $class->max_participants,
                'current_participants' => $class->current_participants,
                'available_slots' => $class->max_participants - $class->current_participants,
                'start_date' => $class->start_date,
                'end_date' => $class->end_date,
                'registration_deadline' => $class->registration_deadline,
                'location' => $class->location,
                'meeting_link' => $class->meeting_link,
                'requirements' => $class->requirements,
                'benefits' => $class->benefits,
                'category' => [
                    'id' => $class->category->id,
                    'name' => $class->category->name,
                    'slug' => $class->category->slug,
                ],
                'is_full' => $class->current_participants >= $class->max_participants,
                'registration_open' => now() < $class->registration_deadline,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Class retrieved successfully',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve class',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
