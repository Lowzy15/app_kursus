@extends('layouts.admin')

@section('title', 'Classes')
@section('page-title', 'Classes Management')

@section('breadcrumb')
    <span>Admin</span> / <span class="text-primary-600">Classes</span>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-lg font-medium text-gray-900">All Classes</h3>
            <p class="text-sm text-gray-600">Manage your course classes</p>
        </div>
        <a href="{{ route('admin.classes.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Add Class
        </a>
    </div>

    <!-- Classes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $class)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <!-- Image -->
            <div class="aspect-video bg-gray-200 relative">
                @if($class->image)
                    <img src="{{ asset('storage/' . $class->image) }}" 
                         alt="{{ $class->title }}" 
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-image text-4xl text-gray-400"></i>
                    </div>
                @endif
                
                <!-- Status Badge -->
                <div class="absolute top-3 left-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $class->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($class->status) }}
                    </span>
                </div>
                
                <!-- Type Badge -->
                <div class="absolute top-3 right-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ ucfirst($class->type) }}
                    </span>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="flex items-start justify-between mb-2">
                    <h4 class="text-lg font-semibold text-gray-900 line-clamp-2">{{ $class->title }}</h4>
                </div>
                
                <p class="text-sm text-gray-600 mb-3">{{ $class->category->name }}</p>
                
                <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ $class->description }}</p>
                
                <!-- Stats -->
                <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-clock mr-2 text-primary-500"></i>
                        {{ $class->duration_hours }}h
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-users mr-2 text-primary-500"></i>
                        {{ $class->current_participants }}/{{ $class->max_participants }}
                    </div>
                </div>
                
                <!-- Price -->
                <div class="flex items-center justify-between mb-4">
                    <div>
                        @if($class->discount_price)
                            <span class="text-lg font-bold text-primary-600">Rp {{ number_format($class->discount_price, 0, ',', '.') }}</span>
                            <span class="text-sm text-gray-500 line-through ml-2">Rp {{ number_format($class->price, 0, ',', '.') }}</span>
                        @else
                            <span class="text-lg font-bold text-primary-600">Rp {{ number_format($class->price, 0, ',', '.') }}</span>
                        @endif
                    </div>
                    <span class="text-xs text-gray-500">{{ $class->registrations_count }} registrations</span>
                </div>
                
                <!-- Actions -->
                <div class="flex items-center justify-between">
                    <button onclick="toggleStatus({{ $class->id }})" 
                            class="text-sm {{ $class->status === 'published' ? 'text-yellow-600 hover:text-yellow-700' : 'text-green-600 hover:text-green-700' }} font-medium">
                        {{ $class->status === 'published' ? 'Unpublish' : 'Publish' }}
                    </button>
                    
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('admin.classes.show', $class) }}" 
                           class="text-gray-600 hover:text-blue-600 transition-colors" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.classes.edit', $class) }}" 
                           class="text-gray-600 hover:text-primary-600 transition-colors" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="deleteClass({{ $class->id }})" 
                                class="text-gray-600 hover:text-red-600 transition-colors" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-chalkboard-teacher text-4xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No classes found</h3>
            <p class="text-gray-500 mb-6">Get started by creating your first class.</p>
            <a href="{{ route('admin.classes.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Add Class
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($classes->hasPages())
        <div class="flex justify-center">
            {{ $classes->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function toggleStatus(id) {
    fetch(`/admin/classes/${id}/toggle-status`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': window.csrfToken,
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function deleteClass(id) {
    if (confirm('Are you sure you want to delete this class? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/classes/${id}`;
        form.innerHTML = `
            <input type="hidden" name="_token" value="${window.csrfToken}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
