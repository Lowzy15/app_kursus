<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Registration;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_classes' => ClassModel::count(),
            'active_classes' => ClassModel::where('status', 'published')->count(),
            'total_registrations' => Registration::count(),
            'pending_registrations' => Registration::where('registration_status', 'pending')->count(),
            'total_categories' => Category::count(),
            'total_revenue' => Registration::where('payment_status', 'paid')->sum('paid_amount'),
        ];

        $recent_registrations = Registration::with('class')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $popular_classes = ClassModel::withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_registrations', 'popular_classes'));
    }
}
