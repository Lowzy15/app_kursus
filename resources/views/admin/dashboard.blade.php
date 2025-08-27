@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Message -->
    @if (session('success'))
        <div class="bg-primary-50 border border-primary-200 rounded-lg p-4">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-primary-600 mr-3"></i>
                <div>
                    <h3 class="font-medium text-primary-800">{{ session('success') }}</h3>
                    <p class="text-sm text-primary-600">Welcome to your dashboard</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Classes</p>
                    <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $stats['total_classes'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Active Classes</p>
                    <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $stats['active_classes'] }}</p>
                </div>
                <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-play-circle text-primary-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 sm:col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Registrations</p>
                    <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $stats['total_registrations'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-purple-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Pending</p>
                    <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $stats['pending_registrations'] }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Categories</p>
                    <p class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $stats['total_categories'] }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-layer-group text-indigo-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Revenue</p>
                    <p class="text-xl sm:text-2xl font-bold text-gray-900">
                        Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-emerald-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Panel -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-info-circle text-primary-600 mr-2"></i>
            Quick Info
        </h3>
        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <h4 class="font-medium text-gray-900 mb-2">Admin Features</h4>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• Manage classes and categories</li>
                    <li>• View registrations</li>
                    <li>• Monitor statistics</li>
                </ul>
            </div>
            <div>
                <h4 class="font-medium text-gray-900 mb-2">Mobile App</h4>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• Browse classes</li>
                    <li>• Register for courses</li>
                    <li>• Track registration status</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
