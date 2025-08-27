@extends('layouts.admin')

@section('title', 'Edit Class')
@section('page-title', 'Edit Class')

@section('breadcrumb')
    <span>Admin</span> / <a href="{{ route('admin.classes.index') }}" class="text-primary-600">Classes</a> / <span class="text-primary-600">Edit</span>
@endsection

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.classes.update', $class) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Basic Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Basic Information</h3>
            
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select id="category_id" name="category_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $class->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Type -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Class Type</label>
                    <select id="type" name="type" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                        <option value="">Select Type</option>
                        <option value="online" {{ old('type', $class->type) == 'online' ? 'selected' : '' }}>Online</option>
                        <option value="offline" {{ old('type', $class->type) == 'offline' ? 'selected' : '' }}>Offline</option>
                        <option value="hybrid" {{ old('type', $class->type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Title -->
            <div class="mt-6">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Class Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $class->title) }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mt-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">{{ old('description', $class->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Content -->
            <div class="mt-6">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Detailed Content (Optional)</label>
                <textarea id="content" name="content" rows="6"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">{{ old('content', $class->content) }}</textarea>
                @error('content')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Image -->
            @if($class->image)
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                <img src="{{ asset('storage/' . $class->image) }}" alt="{{ $class->title }}" class="w-48 h-32 object-cover rounded-lg border border-gray-200">
            </div>
            @endif

            <!-- Image -->
            <div class="mt-6">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Class Image</label>
                <input type="file" id="image" name="image" accept="image/*"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                <p class="mt-1 text-sm text-gray-500">Upload new image to replace current one (JPEG, PNG, GIF, max 2MB)</p>
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Pricing & Capacity -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Pricing & Capacity</h3>
            
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price', $class->price) }}" required min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Discount Price -->
                <div>
                    <label for="discount_price" class="block text-sm font-medium text-gray-700 mb-2">Discount Price (Rp) - Optional</label>
                    <input type="number" id="discount_price" name="discount_price" value="{{ old('discount_price', $class->discount_price) }}" min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                    @error('discount_price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Duration -->
                <div>
                    <label for="duration_hours" class="block text-sm font-medium text-gray-700 mb-2">Duration (Hours)</label>
                    <input type="number" id="duration_hours" name="duration_hours" value="{{ old('duration_hours', $class->duration_hours) }}" required min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                    @error('duration_hours')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6">
                <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">Maximum Participants</label>
                <input type="number" id="max_participants" name="max_participants" value="{{ old('max_participants', $class->max_participants) }}" required min="1"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                <p class="mt-1 text-sm text-gray-500">Current participants: {{ $class->current_participants }}</p>
                @error('max_participants')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Schedule & Location -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Schedule & Location</h3>
            
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Start Date -->
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                    <input type="datetime-local" id="start_date" name="start_date" value="{{ old('start_date', $class->start_date->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- End Date -->
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                    <input type="datetime-local" id="end_date" name="end_date" value="{{ old('end_date', $class->end_date->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                    @error('end_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Registration Deadline -->
                <div>
                    <label for="registration_deadline" class="block text-sm font-medium text-gray-700 mb-2">Registration Deadline</label>
                    <input type="datetime-local" id="registration_deadline" name="registration_deadline" value="{{ old('registration_deadline', $class->registration_deadline->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                    @error('registration_deadline')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Location -->
            <div class="mt-6">
                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location (for Offline/Hybrid)</label>
                <input type="text" id="location" name="location" value="{{ old('location', $class->location) }}" 
                       placeholder="e.g., Jakarta Tech Hub, Kuningan"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Meeting Link -->
            <div class="mt-6">
                <label for="meeting_link" class="block text-sm font-medium text-gray-700 mb-2">Meeting Link (for Online/Hybrid)</label>
                <input type="url" id="meeting_link" name="meeting_link" value="{{ old('meeting_link', $class->meeting_link) }}" 
                       placeholder="https://zoom.us/j/example"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                @error('meeting_link')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Requirements & Benefits -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Requirements & Benefits</h3>
            
            <!-- Requirements -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Requirements</label>
                <div id="requirements-container" class="space-y-2">
                    @if($class->requirements && count($class->requirements) > 0)
                        @foreach($class->requirements as $index => $requirement)
                        <div class="flex items-center space-x-2">
                            <input type="text" name="requirements[]" value="{{ old('requirements.' . $index, $requirement) }}" 
                                   placeholder="e.g., Basic programming knowledge"
                                   class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                            <button type="button" onclick="removeField(this)" class="px-3 py-3 text-red-600 hover:text-red-700">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        @endforeach
                    @else
                        <div class="flex items-center space-x-2">
                            <input type="text" name="requirements[]" value="{{ old('requirements.0') }}" 
                                   placeholder="e.g., Basic programming knowledge"
                                   class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                            <button type="button" onclick="removeField(this)" class="px-3 py-3 text-red-600 hover:text-red-700">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @endif
                </div>
                <button type="button" onclick="addRequirement()" class="mt-2 text-sm text-primary-600 hover:text-primary-700">
                    + Add Requirement
                </button>
            </div>

            <!-- Benefits -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Benefits</label>
                <div id="benefits-container" class="space-y-2">
                    @if($class->benefits && count($class->benefits) > 0)
                        @foreach($class->benefits as $index => $benefit)
                        <div class="flex items-center space-x-2">
                            <input type="text" name="benefits[]" value="{{ old('benefits.' . $index, $benefit) }}" 
                                   placeholder="e.g., Certificate of completion"
                                   class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                            <button type="button" onclick="removeField(this)" class="px-3 py-3 text-red-600 hover:text-red-700">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        @endforeach
                    @else
                        <div class="flex items-center space-x-2">
                            <input type="text" name="benefits[]" value="{{ old('benefits.0') }}" 
                                   placeholder="e.g., Certificate of completion"
                                   class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                            <button type="button" onclick="removeField(this)" class="px-3 py-3 text-red-600 hover:text-red-700">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @endif
                </div>
                <button type="button" onclick="addBenefit()" class="mt-2 text-sm text-primary-600 hover:text-primary-700">
                    + Add Benefit
                </button>
            </div>
        </div>

        <!-- Status Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Status Information</h3>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Current Status</label>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $class->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($class->status) }}
                    </span>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Participants</label>
                    <p class="text-sm text-gray-900">{{ $class->current_participants }} / {{ $class->max_participants }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Created</label>
                    <p class="text-sm text-gray-900">{{ $class->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.classes.index') }}" 
               class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors">
                Update Class
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
function addRequirement() {
    const container = document.getElementById('requirements-container');
    const div = document.createElement('div');
    div.className = 'flex items-center space-x-2';
    div.innerHTML = `
        <input type="text" name="requirements[]" placeholder="e.g., Basic programming knowledge"
               class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        <button type="button" onclick="removeField(this)" class="px-3 py-3 text-red-600 hover:text-red-700">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(div);
}

function addBenefit() {
    const container = document.getElementById('benefits-container');
    const div = document.createElement('div');
    div.className = 'flex items-center space-x-2';
    div.innerHTML = `
        <input type="text" name="benefits[]" placeholder="e.g., Certificate of completion"
               class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        <button type="button" onclick="removeField(this)" class="px-3 py-3 text-red-600 hover:text-red-700">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(div);
}

function removeField(button) {
    button.parentElement.remove();
}

// Show/hide location and meeting link based on type
document.getElementById('type').addEventListener('change', function() {
    const type = this.value;
    const locationField = document.getElementById('location').parentElement;
    const meetingField = document.getElementById('meeting_link').parentElement;
    
    if (type === 'online') {
        locationField.style.display = 'none';
        meetingField.style.display = 'block';
    } else if (type === 'offline') {
        locationField.style.display = 'block';
        meetingField.style.display = 'none';
    } else if (type === 'hybrid') {
        locationField.style.display = 'block';
        meetingField.style.display = 'block';
    } else {
        locationField.style.display = 'block';
        meetingField.style.display = 'block';
    }
});

// Trigger on page load
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('type').dispatchEvent(new Event('change'));
});
</script>
@endsection
