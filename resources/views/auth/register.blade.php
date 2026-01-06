<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-indigo-100 via-white to-indigo-100 p-4">
        <div class="max-w-4xl w-full bg-white shadow-2xl rounded-2xl p-8 md:p-12">

            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <x-authentication-card-logo />
            </div>

            <h2 class="text-3xl font-bold text-center text-indigo-700 mb-8">
                Student Enrollment Request
            </h2>

            <!-- Validation Errors -->
            <x-validation-errors class="mb-4" />

            <!-- Success message -->
            @if(session('success'))
            <div class="mb-4 p-4 rounded bg-green-100 text-green-800 font-medium text-center">
                {{ session('success') }}
            </div>
            @endif

            <form method="POST" action="{{ route('enrollment-requests.store') }}" class="space-y-8">
                @csrf

                <!-- Student Info -->
                <div>
                    <h3 class="text-xl font-semibold text-indigo-600 mb-4">Student Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="full_name" :value="'Full Name'" />
                            <x-input id="full_name" class="block mt-1 w-full" type="text" name="full_name" :value="old('full_name')" required autofocus />
                        </div>
                        <div>
                            <x-label for="email" :value="'Email'" />
                            <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
                        </div>
                        <div>
                            <x-label for="lrn" :value="'LRN'" />
                            <x-input id="lrn" class="block mt-1 w-full" type="text" name="lrn" :value="old('lrn')" required />
                        </div>
                        <div>
                            <x-label for="birth_date" :value="'Birth Date'" />
                            <x-input id="birth_date" class="block mt-1 w-full" type="date" name="birth_date" :value="old('birth_date')" required />
                        </div>
                        <div>
                            <x-label for="gender" :value="'Gender'" />
                            <select name="gender" id="gender" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                        <div>
                            <x-label for="grade_level" :value="'Grade Level'" />
                            <x-input id="grade_level" class="block mt-1 w-full" type="text" name="grade_level" :value="old('grade_level')" required />
                        </div>
                        <div>
                            <x-label for="address" :value="'Address'" />
                            <x-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address')" required />
                        </div>
                        <div class="md:col-span-2">
                            <x-label for="past_school" :value="'Previous School'" />
                            <x-input id="past_school" class="block mt-1 w-full" type="text" name="past_school" :value="old('past_school')" />
                        </div>
                    </div>
                </div>

                <!-- Parent/Guardian Info -->
                <div>
                    <h3 class="text-xl font-semibold text-indigo-600 mb-4">Parent / Guardian Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Father -->
                        <div>
                            <x-label for="father_name" :value="'Father’s Name'" />
                            <x-input id="father_name" class="block mt-1 w-full" type="text" name="father_name" :value="old('father_name')" />
                        </div>
                        <div>
                            <x-label for="father_contact" :value="'Father’s Contact'" />
                            <x-input id="father_contact" class="block mt-1 w-full" type="text" name="father_contact" :value="old('father_contact')" />
                        </div>

                        <!-- Mother -->
                        <div>
                            <x-label for="mother_name" :value="'Mother’s Name'" />
                            <x-input id="mother_name" class="block mt-1 w-full" type="text" name="mother_name" :value="old('mother_name')" />
                        </div>
                        <div>
                            <x-label for="mother_contact" :value="'Mother’s Contact'" />
                            <x-input id="mother_contact" class="block mt-1 w-full" type="text" name="mother_contact" :value="old('mother_contact')" />
                        </div>

                        <!-- Guardian (optional) -->
                        <div>
                            <x-label for="guardian_name" :value="'Guardian Name (Optional)'" />
                            <x-input id="guardian_name" class="block mt-1 w-full" type="text" name="guardian_name" :value="old('guardian_name')" />
                        </div>
                        <div>
                            <x-label for="guardian_contact" :value="'Guardian Contact (Optional)'" />
                            <x-input id="guardian_contact" class="block mt-1 w-full" type="text" name="guardian_contact" :value="old('guardian_contact')" />
                        </div>
                    </div>
                </div>

                <!-- Terms & Conditions -->
                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" required />
                            <div class="ms-2 text-sm text-gray-600">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline hover:text-indigo-900">'.__('Terms of Service').'</a>',
                                'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline hover:text-indigo-900">'.__('Privacy Policy').'</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
                @endif

                <!-- Submit -->
                <div class="flex justify-end mt-6">
                    <x-button class="px-6 py-2 text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-md">
                        Submit Enrollment Request
                    </x-button>
                </div>

                <!-- Login link -->
                <div class="flex justify-start mt-4 text-sm">
                    Already have an account?
                    <a class="underline ml-2 text-indigo-600 hover:text-indigo-900" href="{{ route('login') }}">
                        Login here
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-guest-layout>