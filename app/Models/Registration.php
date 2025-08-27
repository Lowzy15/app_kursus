<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'participant_name',
        'participant_email',
        'participant_phone',
        'participant_birth_date',
        'gender',
        'address',
        'occupation',
        'notes',
        'paid_amount',
        'payment_status',
        'payment_method',
        'payment_reference',
        'payment_date',
        'registration_status',
        'registration_code',
    ];

    protected function casts(): array
    {
        return [
            'participant_birth_date' => 'date',
            'paid_amount' => 'decimal:2',
            'payment_date' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($registration) {
            if (empty($registration->registration_code)) {
                $registration->registration_code = 'REG-' . strtoupper(Str::random(8));
            }
        });
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }
}
