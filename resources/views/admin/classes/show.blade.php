@extends('layouts.admin')

@section('title', 'View Class')
@section('page-title', $class->title)

@section('breadcrumb')
    <span>Admin</span> / <a href="{{ route('admin.classes.index') }}" class="text-primary-600">Classes</a> / <span
        class="text-primary-600">{{ $class->title }}</span>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- Class Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            @if ($class->image)
                <div class="aspect-video bg-gray-200">
                    <img src="{{ asset('storage/' . $class->image) }}" alt="{{ $class->title }}"
                        class="w-full h-full object-cover">
                </div>
            @endif

            <div class="p-6">
                <div class="flex justify-between items-start mb-6">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h1 class="text-2xl font-bold text-gray-900">{{ $class->title }}</h1>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $class->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($class->status) }}
                            </span>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ ucfirst($class->type) }}
                            </span>
                        </div>
                        <p class="text-gray-600">{{ $class->category->name }}</p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.classes.edit', $class) }}"
                            class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors">
                            Edit Class
                        </a>
                        <button onclick="toggleStatus({{ $class->id }})"
                            class="px-4 py-2 {{ $class->status === 'published' ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} text-white font-medium rounded-lg transition-colors">
                            {{ $class->status === 'published' ? 'Unpublish' : 'Publish' }}
                        </button>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6 mb-6">
                    <!-- Pricing -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-medium text-gray-900 mb-2">Pricing</h3>
                        <div class="space-y-1">
                            @if ($class->discount_price)
                                <p class="text-2xl font-bold text-primary-600">Rp
                                    {{ number_format($class->discount_price, 0, ',', '.') }}</p>
                                <p class="text-sm text-gray-500 line-through">Rp
                                    {{ number_format($class->price, 0, ',', '.') }}</p>
                                <p class="text-xs text-green-600 font-medium">{{ $class->discount_percentage }}% OFF</p>
                            @else
                                <p class="text-2xl font-bold text-primary-600">Rp
                                    {{ number_format($class->price, 0, ',', '.') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Participants -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-medium text-gray-900 mb-2">Participants</h3>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ $class->current_participants }}/{{ $class->max_participants }}</p>
                        <p class="text-xs text-gray-500">{{ $class->max_participants - $class->current_participants }}
                            slots available</p>
                    </div>

                    <!-- Duration -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-medium text-gray-900 mb-2">Duration</h3>
                        <p class="text-2xl font-bold text-gray-900">{{ $class->duration_hours }}h</p>
                        <p class="text-xs text-gray-500">Total learning time</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Description -->
                    <div>
                        <h3 class="font-medium text-gray-900 mb-2">Description</h3>
                        <p class="text-gray-600">{{ $class->description }}</p>
                    </div>

                    <!-- Schedule -->
                    <div>
                        <h3 class="font-medium text-gray-900 mb-2">Schedule</h3>
                        <div class="space-y-2 text-sm">
                            <p><span class="font-medium">Start:</span> {{ $class->start_date->format('M d, Y H:i') }}</p>
                            <p><span class="font-medium">End:</span> {{ $class->end_date->format('M d, Y H:i') }}</p>
                            <p><span class="font-medium">Registration until:</span>
                                {{ $class->registration_deadline->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                @if ($class->location || $class->meeting_link)
                    <div class="mt-6">
                        <h3 class="font-medium text-gray-900 mb-2">Location & Access</h3>
                        <div class="grid md:grid-cols-2 gap-4">
                            @if ($class->location)
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Location</p>
                                    <p class="text-gray-900">{{ $class->location }}</p>
                                </div>
                            @endif

                            @if ($class->meeting_link)
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Meeting Link</p>
                                    <a href="{{ $class->meeting_link }}" target="_blank"
                                        class="text-primary-600 hover:text-primary-700">
                                        {{ $class->meeting_link }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($class->requirements || $class->benefits)
                    <div class="mt-6 grid md:grid-cols-2 gap-6">
                        @if ($class->requirements)
                            <div>
                                <h3 class="font-medium text-gray-900 mb-2">Requirements</h3>
                                <ul class="text-sm text-gray-600 space-y-1">
                                    @foreach ($class->requirements as $requirement)
                                        <li>• {{ $requirement }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($class->benefits)
                            <div>
                                <h3 class="font-medium text-gray-900 mb-2">Benefits</h3>
                                <ul class="text-sm text-gray-600 space-y-1">
                                    @foreach ($class->benefits as $benefit)
                                        <li>• {{ $benefit }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Registrations List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                Registrations ({{ $class->registrations->count() }})
            </h3>

            @if ($class->registrations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Participant</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($class->registrations as $registration)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $registration->participant_name }}</div>
                                            <div class="text-sm text-gray-500">{{ $registration->participant_email }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if ($registration->registration_status === 'approved') bg-green-100 text-green-800
                                    @elseif($registration->registration_status === 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($registration->registration_status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if ($registration->payment_status === 'paid') bg-green-100 text-green-800
                                    @elseif($registration->payment_status === 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($registration->payment_status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $registration->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">No registrations yet.</p>
            @endif
        </div>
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
    </script>
@endsection
