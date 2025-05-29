@include('components.header')
@include('components.errorMsg')

<div class="flex items-center min-h-screen p-6 bg-gray-100 dark:bg-gray-900">
    <div class="flex-1 h-full max-w-2xl mx-auto overflow-hidden bg-white rounded-lg shadow-xl dark:bg-gray-800">
        <div class="flex flex-col items-center justify-center p-6 sm:p-12">
            <div class="w-full">
                <h1 class="mb-4 text-xl font-semibold text-purple-600 dark:text-gray-200">Reset Password</h1>

                <!-- Reset Password Form -->
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="flex flex-wrap gap-4">
                        <div class="w-full md:w-5/12">
                            <label class="block mt-4 text-sm mb-4">
                                <span class="text-gray-700 dark:text-gray-400">Email</span>
                                <input class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                       type="email" name="email" placeholder="Email" required
                                >
                            </label>
                        </div>
                        <!-- Password Field -->
                        <div class="w-full md:w-5/12">
                            <label class="block mt-4 text-sm mb-4">
                                <span class="text-gray-700 dark:text-gray-400">Password</span>
                                <input
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                    type="password" name="password" placeholder="********" required />
                            </label>
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="w-full md:w-5/12">
                            <label class="block mt-4 text-sm mb-4">
                                <span class="text-gray-700 dark:text-gray-400">Confirm Password</span>
                                <input
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                    type="password" name="password_confirmation" placeholder="********" />
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end mt-8">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700 w-fit">
                            Reset Password
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@include('components.footer')
