@extends('layouts.admin')

@section('title', 'Registration Details')
@section('page-title', 'Registration Details')

@section('breadcrumb')
    <span>Admin</span> / <a href="{{ route('admin.registrations.index') }}" class="text-primary-600">Registrations</a> / <span class="text-primary-600">{{ $registration->registration_code }}</span>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Registration Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $registration->participant_name }}</h1>
                <p class="text-gray-600">Registration Code: <span class="font-mono font-medium">{{ $registration->registration_code }}</span></p>
            </div>
            
            <div class="flex items-center space-x-3">
                <!-- Status Badges -->
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    @if($registration->registration_status === 'approved') bg-green-100 text-green-800
                    @elseif($registration->registration_status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($registration->registration_status === 'rejected') bg-red-100 text-red-800
                    @elseif($registration->registration_status === 'completed') bg-blue-100 text-blue-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst($registration->registration_status) }}
                </span>
                
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    @if($registration->payment_status === 'paid') bg-green-100 text-green-800
                    @elseif($registration->payment_status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($registration->payment_status === 'cancelled') bg-red-100 text-red-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst($registration->payment_status) }}
                </span>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="flex flex-wrap gap-3">
            <div class="flex items-center space-x-2">
                <label class="text-sm font-medium text-gray-700">Status:</label>
                <select id="registration-status" onchange="updateRegistrationStatus()" 
                        class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="pending" {{ $registration->registration_status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $registration->registration_status === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $registration->registration_status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="completed" {{ $registration->registration_status === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            
            <div class="flex items-center space-x-2">
                <label class="text-sm font-medium text-gray-700">Payment:</label>
                <select id="payment-status" onchange="updatePaymentStatus()" 
                        class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="pending" {{ $registration->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ $registration->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="cancelled" {{ $registration->payment_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="refunded" {{ $registration->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Participant Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Details -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Participant Information</h3>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Full Name</dt>
                        <dd class="text-gray-900">{{ $registration->participant_name }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Email</dt>
                        <dd class="text-gray-900">
                            <a href="mailto:{{ $registration->participant_email }}" class="text-primary-600 hover:text-primary-700">
                                {{ $registration->participant_email }}
                            </a>
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Phone</dt>
                        <dd class="text-gray-900">
                            <a href="tel:{{ $registration->participant_phone }}" class="text-primary-600 hover:text-primary-700">
                                {{ $registration->participant_phone }}
                            </a>
                        </dd>
                    </div>
                    
                    @if($registration->participant_birth_date)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Birth Date</dt>
                        <dd class="text-gray-900">{{ \Carbon\Carbon::parse($registration->participant_birth_date)->format('M d, Y') }}</dd>
                    </div>
                    @endif
                    
                    @if($registration->gender)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Gender</dt>
                        <dd class="text-gray-900">{{ ucfirst($registration->gender) }}</dd>
                    </div>
                    @endif
                    
                    @if($registration->occupation)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Occupation</dt>
                        <dd class="text-gray-900">{{ $registration->occupation }}</dd>
                    </div>
                    @endif
                </div>
                
                @if($registration->address)
                <div class="mt-6">
                    <dt class="text-sm font-medium text-gray-500 mb-1">Address</dt>
                    <dd class="text-gray-900">{{ $registration->address }}</dd>
                </div>
                @endif
                
                @if($registration->notes)
                <div class="mt-6">
                    <dt class="text-sm font-medium text-gray-500 mb-1">Notes</dt>
                    <dd class="text-gray-900">{{ $registration->notes }}</dd>
                </div>
                @endif
            </div>

            <!-- Class Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Class Information</h3>
                
                <div class="flex items-start space-x-4">
                    @if($registration->class->image)
                    <img src="{{ asset('storage/' . $registration->class->image) }}" 
                         alt="{{ $registration->class->title }}" 
                         class="w-24 h-16 rounded-lg object-cover">
                    @else
                    <div class="w-24 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                        <i class="fas fa-image text-gray-400"></i>
                    </div>
                    @endif
                    
                    <div class="flex-1">
                        <h4 class="text-lg font-semibold text-gray-900 mb-1">
                            <a href="{{ route('admin.classes.show', $registration->class) }}" class="text-primary-600 hover:text-primary-700">
                                {{ $registration->class->title }}
                            </a>
                        </h4>
                        <p class="text-gray-600 mb-2">{{ $registration->class->category->name }}</p>
                        
                        <div class="grid md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium text-gray-700">Type:</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 ml-2">
                                    {{ ucfirst($registration->class->type) }}
                                </span>
                            </div>
                            
                            <div>
                                <span class="font-medium text-gray-700">Duration:</span>
                                <span class="text-gray-900 ml-1">{{ $registration->class->duration_hours }} hours</span>
                            </div>
                            
                            <div>
                                <span class="font-medium text-gray-700">Start Date:</span>
                                <span class="text-gray-900 ml-1">{{ $registration->class->start_date->format('M d, Y H:i') }}</span>
                            </div>
                            
                            <div>
                                <span class="font-medium text-gray-700">End Date:</span>
                                <span class="text-gray-900 ml-1">{{ $registration->class->end_date->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                        
                        @if($registration->class->location)
                        <div class="mt-2 text-sm">
                            <span class="font-medium text-gray-700">Location:</span>
                            <span class="text-gray-900 ml-1">{{ $registration->class->location }}</span>
                        </div>
                        @endif
                        
                        @if($registration->class->meeting_link)
                        <div class="mt-2 text-sm">
                            <span class="font-medium text-gray-700">Meeting Link:</span>
                            <a href="{{ $registration->class->meeting_link }}" target="_blank" class="text-primary-600 hover:text-primary-700 ml-1">
                                Access Link
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment & Timeline -->
        <div class="space-y-6">
            <!-- Payment Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Details</h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="font-medium text-gray-700">Amount</span>
                        <span class="text-lg font-bold text-gray-900">
                            Rp {{ number_format($registration->paid_amount, 0, ',', '.') }}
                        </span>
                    </div>
                    
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-700">Payment Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($registration->payment_status === 'paid') bg-green-100 text-green-800
                            @elseif($registration->payment_status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($registration->payment_status === 'cancelled') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($registration->payment_status) }}
                        </span>
                    </div>
                    
                    @if($registration->payment_method)
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-700">Payment Method</span>
                        <span class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $registration->payment_method)) }}</span>
                    </div>
                    @endif
                    
                    @if($registration->payment_date)
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-700">Payment Date</span>
                        <span class="text-gray-900">{{ $registration->payment_date->format('M d, Y H:i') }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Registration Timeline -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Timeline</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-primary-500 rounded-full mr-3"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Registration Created</p>
                            <p class="text-xs text-gray-500">{{ $registration->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    
                    @if($registration->payment_date)
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Payment Received</p>
                            <p class="text-xs text-gray-500">{{ $registration->payment_date->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($registration->registration_status === 'approved')
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Registration Approved</p>
                            <p class="text-xs text-gray-500">{{ $registration->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($registration->registration_status === 'completed')
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-purple-500 rounded-full mr-3"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Class Completed</p>
                            <p class="text-xs text-gray-500">{{ $registration->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Actions</h3>
                
                <div class="space-y-3">
                    <a href="mailto:{{ $registration->participant_email }}?subject=Regarding Your Registration {{ $registration->registration_code }}" 
                       class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 font-medium rounded-lg transition-colors">
                        <i class="fas fa-envelope mr-2"></i>
                        Send Email
                    </a>
                    
                    <button onclick="downloadCertificate()" 
                            class="w-full inline-flex justify-center items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors">
                        <i class="fas fa-certificate mr-2"></i>
                        Generate Certificate
                    </button>
                    
                    <button onclick="deleteRegistration()" 
                            class="w-full inline-flex justify-center items-center px-4 py-2 border border-red-300 text-red-700 bg-white hover:bg-red-50 font-medium rounded-lg transition-colors">
                        <i class="fas fa-trash mr-2"></i>
                        Delete Registration
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function updateRegistrationStatus() {
    const status = document.getElementById('registration-status').value;
    
    fetch(`/admin/registrations/{{ $registration->id }}/update-status`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': window.csrfToken,
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message and reload
            alert('Registration status updated successfully!');
            location.reload();
        } else {
            alert('Failed to update status: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating status.');
    });
}

function updatePaymentStatus() {
    const paymentStatus = document.getElementById('payment-status').value;
    
    fetch(`/admin/registrations/{{ $registration->id }}/update-payment`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': window.csrfToken,
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            payment_status: paymentStatus,
            payment_method: 'admin_update'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Payment status updated successfully!');
            location.reload();
        } else {
            alert('Failed to update payment status: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating payment status.');
    });
}

function downloadCertificate() {
    // TODO: Implement certificate generation
    alert('Certificate generation feature will be implemented soon.');
}

function deleteRegistration() {
    if (confirm('Are you sure you want to delete this registration? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/registrations/{{ $registration->id }}`;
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
