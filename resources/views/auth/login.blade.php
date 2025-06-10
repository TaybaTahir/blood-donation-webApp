@include('components.header')

<div class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="flex flex-col md:flex-row w-full m-4 max-w-6xl border border-black shadow-lg rounded-2xl overflow-hidden">

        <!-- Image section -->
        <div class="w-full md:w-4/12">
            <img src="{{ asset('./assets/img/blood.jpg') }}" class="h-full w-full object-cover" alt="Blood Donation">
        </div>

        <!-- Form section -->
        <div class="w-full md:w-8/12">
            <div class="bg-white p-6 w-full h-full">
                    <h1 class="text-xl font-semibold text-purple-600 dark:text-gray-200">Login</h1>

                    @include('components.errorMsg')
                <form action="{{ route('loginPost') }}" method="POST">
                @csrf

                <label class="block text-sm mb-4 mt-4">
                    <span class="text-gray-700 dark:text-gray-400">Email</span>
                    <input
                        class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                        placeholder="Jane Doe" name="email" value="{{ old('email') }}" required />
                </label>

                <label class="block mt-4 text-sm mb-4">
                    <span class="text-gray-700 dark:text-gray-400">Password</span>
                    <input
                        class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                        placeholder="************" name="password" type="password" required />
                </label>

                <p class="mt-1">
                    <a class="text-xs font-light text-purple-600 dark:text-purple-400 hover:underline" href="/forgot-password">
                        Forgot Password?
                    </a>
                </p>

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
