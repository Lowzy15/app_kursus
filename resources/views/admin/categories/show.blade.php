@extends('layouts.admin')

@section('title', 'View Category')
@section('page-title', $category->name)

@section('breadcrumb')
    <span>Admin</span> / <a href="{{ route('admin.categories.index') }}" class="text-primary-600">Categories</a> / <span
        class="text-primary-600">{{ $category->name }}</span>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- Category Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-start mb-6">
                <h3 class="text-lg font-medium text-gray-900">Category Details</h3>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.categories.edit', $category) }}"
                        class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors">
                        Edit Category
                    </a>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Name</dt>
                            <dd class="text-lg text-gray-900">{{ $category->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Slug</dt>
                            <dd class="text-sm text-gray-700 font-mono bg-gray-100 px-2 py-1 rounded">{{ $category->slug }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Created</dt>
                            <dd class="text-sm text-gray-700">{{ $category->created_at->format('M d, Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                @if ($category->image)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-2">Image</dt>
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                            class="w-48 h-48 object-cover rounded-lg border border-gray-200">
                    </div>
                @endif
            </div>

            @if ($category->description)
                <div class="mt-6">
                    <dt class="text-sm font-medium text-gray-500 mb-2">Description</dt>
                    <dd class="text-gray-700">{{ $category->description }}</dd>
                </div>
            @endif
        </div>

        <!-- Classes in this Category -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Classes in this Category ({{ $category->classes->count() }})
            </h3>

            @if ($category->classes->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($category->classes as $class)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-medium text-gray-900 line-clamp-2">{{ $class->title }}</h4>
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $class->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($class->status) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $class->description }}</p>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-primary-600 font-medium">
                                    Rp {{ number_format($class->final_price, 0, ',', '.') }}
                                </span>
                                <span class="text-gray-500">
                                    {{ $class->current_participants }}/{{ $class->max_participants }} participants
                                </span>
                            </div>
                            <div class="mt-3 text-right">
                                <a href="{{ route('admin.classes.show', $class) }}"
                                    class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                    View Details →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-chalkboard-teacher text-3xl mb-2"></i>
                    <p>No classes in this category yet.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
