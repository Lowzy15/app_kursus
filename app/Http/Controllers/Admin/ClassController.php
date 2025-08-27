<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::with(['category'])
            ->withCount('registrations')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.classes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'required|numeric|min:0|max:999999999', // Maksimal 999 juta
            'discount_price' => 'nullable|numeric|min:0|max:999999999|lt:price', // Harus lebih kecil dari price
            'duration_hours' => 'required|integer|min:1|max:1000',
            'max_participants' => 'required|integer|min:1|max:10000',
            'type' => 'required|in:online,offline,hybrid',
            'location' => 'nullable|string|max:500',
            'meeting_link' => 'nullable|url|max:500',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'registration_deadline' => 'required|date|before:start_date|after:now',
            'requirements' => 'nullable|array|max:20',
            'requirements.*' => 'nullable|string|max:255',
            'benefits' => 'nullable|array|max:20',
            'benefits.*' => 'nullable|string|max:255',
        ], [
            'price.max' => 'Price cannot exceed 999,999,999',
            'discount_price.max' => 'Discount price cannot exceed 999,999,999',
            'discount_price.lt' => 'Discount price must be less than the regular price',
            'registration_deadline.before' => 'Registration deadline must be before class start date',
            'registration_deadline.after' => 'Registration deadline must be in the future',
            'start_date.after' => 'Start date must be in the future',
            'end_date.after' => 'End date must be after start date',
        ]);

        try {
            $class = new ClassModel();
            $class->category_id = $request->category_id;
            $class->title = $request->title;
            $class->slug = Str::slug($request->title);
            $class->description = $request->description;
            $class->content = $request->content;
            $class->price = $request->price;
            $class->discount_price = $request->discount_price;
            $class->duration_hours = $request->duration_hours;
            $class->max_participants = $request->max_participants;
            $class->current_participants = 0;
            $class->type = $request->type;
            $class->location = $request->location;
            $class->meeting_link = $request->meeting_link;
            $class->start_date = $request->start_date;
            $class->end_date = $request->end_date;
            $class->registration_deadline = $request->registration_deadline;
            $class->status = $request->has('publish_now') ? 'published' : 'draft';
            
            // Handle requirements and benefits
            $class->requirements = $request->requirements ? array_values(array_filter($request->requirements)) : null;
            $class->benefits = $request->benefits ? array_values(array_filter($request->benefits)) : null;

            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->extension();
                $image->storeAs('classes', $imageName, 'public');
                $class->image = 'classes/' . $imageName;
            }

            $class->save();

            return redirect()->route('admin.classes.index')
                ->with('success', 'Class created successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create class: ' . $e->getMessage());
        }
    }

    public function show(ClassModel $class)
    {
        $class->load(['category', 'registrations']);
        return view('admin.classes.show', compact('class'));
    }

    public function edit(ClassModel $class)
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.classes.edit', compact('class', 'categories'));
    }

    public function update(Request $request, ClassModel $class)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'required|numeric|min:0|max:999999999',
            'discount_price' => 'nullable|numeric|min:0|max:999999999|lt:price',
            'duration_hours' => 'required|integer|min:1|max:1000',
            'max_participants' => 'required|integer|min:1|max:10000',
            'type' => 'required|in:online,offline,hybrid',
            'location' => 'nullable|string|max:500',
            'meeting_link' => 'nullable|url|max:500',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'registration_deadline' => 'required|date|before:start_date',
            'requirements' => 'nullable|array|max:20',
            'requirements.*' => 'nullable|string|max:255',
            'benefits' => 'nullable|array|max:20',
            'benefits.*' => 'nullable|string|max:255',
        ]);

        try {
            $class->category_id = $request->category_id;
            $class->title = $request->title;
            $class->slug = Str::slug($request->title);
            $class->description = $request->description;
            $class->content = $request->content;
            $class->price = $request->price;
            $class->discount_price = $request->discount_price;
            $class->duration_hours = $request->duration_hours;
            $class->max_participants = $request->max_participants;
            $class->type = $request->type;
            $class->location = $request->location;
            $class->meeting_link = $request->meeting_link;
            $class->start_date = $request->start_date;
            $class->end_date = $request->end_date;
            $class->registration_deadline = $request->registration_deadline;
            
            $class->requirements = $request->requirements ? array_values(array_filter($request->requirements)) : null;
            $class->benefits = $request->benefits ? array_values(array_filter($request->benefits)) : null;

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($class->image && Storage::disk('public')->exists($class->image)) {
                    Storage::disk('public')->delete($class->image);
                }

                $image = $request->file('image');
                $imageName = time() . '.' . $image->extension();
                $image->storeAs('classes', $imageName, 'public');
                $class->image = 'classes/' . $imageName;
            }

            $class->save();

            return redirect()->route('admin.classes.index')
                ->with('success', 'Class updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update class: ' . $e->getMessage());
        }
    }

    public function destroy(ClassModel $class)
    {
        try {
            // Delete image if exists
            if ($class->image && Storage::disk('public')->exists($class->image)) {
                Storage::disk('public')->delete($class->image);
            }

            $class->delete();

            return redirect()->route('admin.classes.index')
                ->with('success', 'Class deleted successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete class: ' . $e->getMessage());
        }
    }

    public function toggleStatus(ClassModel $class)
    {
        try {
            $newStatus = $class->status === 'published' ? 'draft' : 'published';
            $class->status = $newStatus;
            $class->save();

            return response()->json([
                'success' => true, 
                'message' => "Class {$newStatus} successfully!",
                'status' => $newStatus
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ], 500);
        }
    }
}
