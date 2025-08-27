<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Registration;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // Revenue Report
        $revenueData = Registration::where('payment_status', 'paid')
            ->selectRaw('DATE(created_at) as date, SUM(paid_amount) as total')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Registration Statistics
        $registrationStats = [
            'total' => Registration::count(),
            'pending' => Registration::where('registration_status', 'pending')->count(),
            'approved' => Registration::where('registration_status', 'approved')->count(),
            'completed' => Registration::where('registration_status', 'completed')->count(),
            'rejected' => Registration::where('registration_status', 'rejected')->count(),
        ];

        // Popular Classes
        $popularClasses = ClassModel::withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->limit(10)
            ->get();

        // Category Performance
        $categoryStats = Category::withCount(['classes', 'classes as registrations_count' => function($query) {
            $query->join('registrations', 'classes.id', '=', 'registrations.class_id');
        }])->get();

        return view('admin.reports.index', compact(
            'revenueData', 
            'registrationStats', 
            'popularClasses',
            'categoryStats'
        ));
    }
}
