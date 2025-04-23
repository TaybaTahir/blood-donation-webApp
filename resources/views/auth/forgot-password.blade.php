@include('partials.header')
@include('layouts.errorMsg')

<div class="flex items-center min-h-screen p-6 bg-gray-300 dark:bg-gray-900">
    <div class="flex-1 h-full max-w-2xl mx-auto overflow-hidden bg-white rounded-lg shadow-xl dark:bg-gray-800">
        <div class="flex flex-col items-center justify-center p-6 sm:p-12">
            <div class="w-full">
                <h1 class="mb-4 text-xl font-semibold text-purple-600 dark:text-gray-200">Forgot Password</h1>

                <!-- Forgot Password Form -->
                <form action="" method="POST">
                    @csrf

                    <!-- Email Field -->
                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Email</span>
                        <input
                            type="email"
                            name="email"
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            placeholder="Jane Doe"
                            required
                        />
                    </label>

                    <div class="flex justify-between items-center mt-4">
                        <!-- "Remember your password? Login" Link -->
                        <div>
                            <p class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:underline">
                                <a href="/login">Remember your password? Login</a>
                            </p>
                        </div>

                        <!-- "Forgot Password" Button -->
                        <div>
                            <button type="submit"
                                    class="w-full items-center px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700">
                                Submit
                            </button>
                        </div>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@include('partials.footer')

