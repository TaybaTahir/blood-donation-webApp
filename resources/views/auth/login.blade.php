@include('components.header')

<div class="flex items-center justify-center min-h-screen p-6 bg-gray-300 dark:bg-gray-900">
    <div class="flex items-center justify-center p-6 sm:p-12 lg:w-1/2 md:w-[1/3] bg-white rounded-2xl shadow-lg">

        <!-- Left Column: Image -->
        <div class="lg:block w-1/2 h-full">
            <img src="{{ asset('assets/img/abc.jpg') }}" alt="Login Image" class="w-full h-full">
        </div>

        <!-- Right Column: Login Form -->
        <div class="w-full lg:w-1/2 px-4 sm:px-12">
            <h1 class="mb-4 text-xl font-semibold text-purple-600 dark:text-gray-200">Login</h1>

            <!-- Error Message -->
            @include('components.errorMsg')

            <form action="{{ route('loginPost') }}" method="POST">
                @csrf

                <!-- Email Field -->
                <label class="block text-sm mb-4">
                    <span class="text-gray-700 dark:text-gray-400">Email</span>
                    <input
                        class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                        placeholder="Jane Doe" name="email" value="{{ old('email') }}" required />
                </label>

                <!-- Password Field -->
                <label class="block mt-4 text-sm mb-4">
                    <span class="text-gray-700 dark:text-gray-400">Password</span>
                    <input
                        class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                        placeholder="************" name="password" type="password" required />
                </label>

                <!-- Forgot Password Link -->
                <p class="mt-1">
                    <a class="text-xs font-light text-purple-600 dark:text-purple-400 hover:underline" href="/forgot-password">
                        Forgot Password?
                    </a>
                </p>

                <!-- Register Link and Login Button -->
                <div class="flex justify-between mt-4">
                    <div class="w-full md:w-8/12">
                        <p class="mt-4">
                            <a class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:underline"
                               href="/">Don't have an account? Register</a>
                        </p>
                    </div>
                    <div class="flex justify-center mt-4">
                        <button type="submit"
                                class="w-full items-center px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700">
                            Login
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@include('components.footer')
