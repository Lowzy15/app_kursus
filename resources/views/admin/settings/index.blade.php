@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Application Settings')

@section('breadcrumb')
    <span>Admin</span> / <span class="text-primary-600">Settings</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-6">General Settings</h3>
        
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="app_name" class="block text-sm font-medium text-gray-700 mb-2">Application Name</label>
                    <input type="text" id="app_name" name="app_name" value="Kelas App" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                </div>
                
                <div>
                    <label for="app_email" class="block text-sm font-medium text-gray-700 mb-2">Contact Email</label>
                    <input type="email" id="app_email" name="app_email" value="admin@kelasapp.com"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                </div>
            </div>
            
            <div>
                <label for="app_description" class="block text-sm font-medium text-gray-700 mb-2">Application Description</label>
                <textarea id="app_description" name="app_description" rows="3" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">Platform pendaftaran kelas online dan offline yang modern dan mudah digunakan.</textarea>
            </div>
            
            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors">
                    Save Settings
                </button>
            </div>
        </form>
    </div>

    <!-- System Information -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-6">System Information</h3>
        
        <dl class="grid md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Laravel Version</dt>
                <dd class="text-sm text-gray-900">{{ app()->version() }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">PHP Version</dt>
                <dd class="text-sm text-gray-900">{{ phpversion() }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Environment</dt>
                <dd class="text-sm text-gray-900">{{ app()->environment() }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Debug Mode</dt>
                <dd class="text-sm text-gray-900">{{ config('app.debug') ? 'Enabled' : 'Disabled' }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
