<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Models\PasswordSetupToken;

use App\Mail\EnrollmentApproved;

class EnrollmentRequestController extends Controller
{
    /**
     * Store enrollment request (STUDENT SIDE)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'      => 'required|string|max:255',
            'email'          => 'required|email|unique:enrollment_requests',
            'lrn'            => 'required|unique:enrollment_requests',
            'birth_date'     => 'required|date',
            'gender'         => 'required|string|in:Male,Female',
            'grade_level'    => 'required|string',
            'address'        => 'required|string',
            'past_school'    => 'nullable|string|max:255',

            // Father
            'father_name'    => 'nullable|string|max:255',
            'father_contact' => 'nullable|string|max:20',

            // Mother
            'mother_name'    => 'nullable|string|max:255',
            'mother_contact' => 'nullable|string|max:20',

            // Guardian (optional)
            'guardian_name'    => 'nullable|string|max:255',
            'guardian_contact' => 'nullable|string|max:20',
        ]);


        EnrollmentRequest::create($validated);

        return back()->with(
            'success',
            'Your enrollment request has been submitted and is under review.'

        );
    }

    /**
     * ADMIN: View all requests
     */
    public function index()
    {
        $requests = EnrollmentRequest::latest()->get();
        return view('admin.enrollment-requests.index', compact('requests'));
    }

    /**
     * ADMIN: Approve enrollment request
     */
    public function approve($id)
    {
        // Find the enrollment request
        $request = EnrollmentRequest::findOrFail($id);

        if ($request->status !== 'pending') {
            return back()->with('error', 'Request already processed.');
        }

        // 1. Create the user (without password yet)
        $user = User::create([
            'name' => $request->full_name,
            'email' => $request->email,
            'lrn' => $request->lrn,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'grade_level' => $request->grade_level,
            'address' => $request->address,
            'past_school' => $request->past_school,
            'father_name' => $request->father_name,
            'father_contact' => $request->father_contact,
            'mother_name' => $request->mother_name,
            'mother_contact' => $request->mother_contact,
            'guardian_name' => $request->guardian_name,
            'guardian_contact' => $request->guardian_contact,
            'password' => '',
        ]);

        // 2. Generate password setup token (this is the part you asked about)
        $token = Str::random(64);

        PasswordSetupToken::create([
            'user_id' => $user->id,
            'token' => $token,
            'expires_at' => now()->addHours(24),
        ]);

        // 3. Mark request as approved
        $request->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        // 4. Send email with token link
        Mail::send('emails.account-verified', ['token' => $token], function ($message) use ($user) {
            $message->to($user->email);
            $message->subject('Your account is ready – Set your password');
        });

        return back()->with('success', 'Enrollment approved and email sent.');
    }


    /**
     * ADMIN: Reject enrollment request
     */
    public function reject($id)
    {
        $request = EnrollmentRequest::findOrFail($id);

        $request->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Enrollment request rejected.');
    }
}
