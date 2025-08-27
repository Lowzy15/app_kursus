<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'participant_name' => 'required|string|max:255',
            'participant_email' => 'required|email|max:255',
            'participant_phone' => 'required|string|max:20',
            'participant_birth_date' => 'nullable|date|before:today',
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'address' => 'nullable|string',
            'occupation' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'payment_method' => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            // Get class details
            $class = ClassModel::with('category')->findOrFail($request->class_id);

            // Check if class is published
            if ($class->status !== 'published') {
                return response()->json([
                    'success' => false,
                    'message' => 'This class is not available for registration'
                ], 400);
            }

            // Check if registration deadline has passed
            if (now() > $class->registration_deadline) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration deadline has passed'
                ], 400);
            }

            // Check if class is full
            if ($class->current_participants >= $class->max_participants) {
                return response()->json([
                    'success' => false,
                    'message' => 'This class is full'
                ], 400);
            }

            // Check for duplicate registration (same email for same class)
            $existingRegistration = Registration::where('class_id', $request->class_id)
                ->where('participant_email', $request->participant_email)
                ->first();

            if ($existingRegistration) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already registered for this class'
                ], 400);
            }

            // Determine the price to be paid
            $paidAmount = $class->discount_price ?? $class->price;

            // Create registration
            $registration = Registration::create([
                'class_id' => $request->class_id,
                'participant_name' => $request->participant_name,
                'participant_email' => $request->participant_email,
                'participant_phone' => $request->participant_phone,
                'participant_birth_date' => $request->participant_birth_date,
                'gender' => $request->gender,
                'address' => $request->address,
                'occupation' => $request->occupation,
                'notes' => $request->notes,
                'paid_amount' => $paidAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'registration_status' => 'pending',
            ]);

            // Update class current participants count
            $class->increment('current_participants');

            DB::commit();

            $data = [
                'registration_code' => $registration->registration_code,
                'participant_name' => $registration->participant_name,
                'participant_email' => $registration->participant_email,
                'class' => [
                    'id' => $class->id,
                    'title' => $class->title,
                    'type' => $class->type,
                    'start_date' => $class->start_date,
                    'end_date' => $class->end_date,
                    'location' => $class->location,
                    'category' => $class->category->name,
                ],
                'paid_amount' => $registration->paid_amount,
                'payment_status' => $registration->payment_status,
                'registration_status' => $registration->registration_status,
                'created_at' => $registration->created_at,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Registration created successfully. Please complete the payment.',
                'data' => $data
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($registrationCode)
    {
        try {
            $registration = Registration::with(['class.category'])
                ->where('registration_code', $registrationCode)
                ->first();

            if (!$registration) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration not found'
                ], 404);
            }

            $data = [
                'registration_code' => $registration->registration_code,
                'participant_name' => $registration->participant_name,
                'participant_email' => $registration->participant_email,
                'participant_phone' => $registration->participant_phone,
                'class' => [
                    'id' => $registration->class->id,
                    'title' => $registration->class->title,
                    'type' => $registration->class->type,
                    'start_date' => $registration->class->start_date,
                    'end_date' => $registration->class->end_date,
                    'location' => $registration->class->location,
                    'meeting_link' => $registration->class->meeting_link,
                    'category' => $registration->class->category->name,
                ],
                'paid_amount' => $registration->paid_amount,
                'payment_status' => $registration->payment_status,
                'payment_method' => $registration->payment_method,
                'payment_date' => $registration->payment_date,
                'registration_status' => $registration->registration_status,
                'created_at' => $registration->created_at,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Registration retrieved successfully',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve registration',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
