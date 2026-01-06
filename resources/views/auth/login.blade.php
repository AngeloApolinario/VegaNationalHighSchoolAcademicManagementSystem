<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-700 via-blue-600 to-purple-700 px-4">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">

            <!-- Logo -->
            <div class="text-center mb-6">
                <x-authentication-card-logo class="mx-auto h-14 w-14" />
                <h1 class="mt-4 text-2xl font-bold text-gray-800">
                    Student Portal
                </h1>
                <p class="text-sm text-gray-500">
                    Login using your Learner Reference Number
                </p>
            </div>

            <!-- Errors -->
            <x-validation-errors class="mb-4" />

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- LRN -->
                <div>
                    <x-label for="lrn" value="Learner Reference Number (LRN)" />
                    <x-input
                        id="lrn"
                        name="lrn"
                        type="text"
                        class="mt-1 block w-full rounded-lg"
                        required
                        autofocus
                        placeholder="123456789012" />
                </div>

                <!-- Password -->
                <div>
                    <x-label for="password" value="Password" />
                    <x-input
                        id="password"
                        name="password"
                        type="password"
                        class="mt-1 block w-full rounded-lg"
                        required
                        placeholder="••••••••" />
                </div>

                <!-- Remember + Forgot -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center">
                        <x-checkbox name="remember" />
                        <span class="ml-2 text-gray-600">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-indigo-600 hover:text-indigo-800 font-medium">
                        Forgot password?
                    </a>
                    @endif
                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    class="w-full py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition">
                    Log in
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center">
                <div class="flex-grow border-t"></div>
                <span class="mx-3 text-sm text-gray-400">New student?</span>
                <div class="flex-grow border-t"></div>
            </div>

            <!-- Register -->
            <a href="{{ route('register') }}"
                class="block text-center w-full py-3 border border-indigo-600 text-indigo-600 rounded-lg font-semibold hover:bg-indigo-50 transition">
                Just enrolling? Join us
            </a>

        </div>
    </div>
</x-guest-layout>