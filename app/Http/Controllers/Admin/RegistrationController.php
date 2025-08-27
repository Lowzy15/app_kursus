<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = Registration::with(['class.category']);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('registration_status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status !== 'all') {
            $query->where('payment_status', $request->payment_status);
        }

        // Search by participant name or email
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('participant_name', 'like', '%' . $request->search . '%')
                  ->orWhere('participant_email', 'like', '%' . $request->search . '%')
                  ->orWhere('registration_code', 'like', '%' . $request->search . '%');
            });
        }

        $registrations = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('admin.registrations.index', compact('registrations'));
    }

    public function show(Registration $registration)
    {
        $registration->load(['class.category']);
        return view('admin.registrations.show', compact('registration'));
    }

    public function updateStatus(Request $request, Registration $registration)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed'
        ]);

        $oldStatus = $registration->registration_status;
        $registration->registration_status = $request->status;
        $registration->save();

        // If rejected, decrease class participant count
        if ($request->status === 'rejected' && $oldStatus !== 'rejected') {
            $registration->class->decrement('current_participants');
        }

        // If approved from rejected, increase participant count
        if ($request->status === 'approved' && $oldStatus === 'rejected') {
            $registration->class->increment('current_participants');
        }

        return response()->json([
            'success' => true,
            'message' => 'Registration status updated successfully!',
            'status' => $request->status
        ]);
    }

    public function updatePaymentStatus(Request $request, Registration $registration)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,cancelled,refunded',
            'payment_method' => 'nullable|string|max:50',
        ]);

        $registration->payment_status = $request->payment_status;
        
        if ($request->payment_status === 'paid') {
            $registration->payment_date = now();
        }
        
        if ($request->payment_method) {
            $registration->payment_method = $request->payment_method;
        }

        $registration->save();

        return response()->json([
            'success' => true,
            'message' => 'Payment status updated successfully!',
            'payment_status' => $request->payment_status
        ]);
    }

    public function destroy(Registration $registration)
    {
        // Decrease class participant count
        $registration->class->decrement('current_participants');
        
        $registration->delete();

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Registration deleted successfully!');
    }
}
