<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnrollmentRequest extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'full_name',
        'email',
        'lrn',
        'birth_date',
        'gender',
        'grade_level',
        'address',
        'past_school',       // newly added
        'father_name',       // parent info
        'father_contact',
        'mother_name',
        'mother_contact',
        'guardian_name',
        'guardian_contact',
        'status',
        'verification_token',
        'approved_at',
    ];

    /**
     * Optional: relationship to the user that will be created after approval
     */
    public function user()
    {
        return $this->hasOne(User::class, 'email', 'email');
    }

    /**
     * Optional: relationship to password setup token
     */
    public function passwordToken()
    {
        return $this->hasOne(PasswordSetupToken::class);
    }
}
