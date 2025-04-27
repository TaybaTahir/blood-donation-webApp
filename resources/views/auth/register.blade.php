@include('components.header')
@include('components.errorMsg')

<div class="min-h-screen flex items-center justify-center bg-gray-300 dark:bg-gray-900 p-6">
    <div class="flex items-center justify-center p-6 sm:p-12 lg:w-1/2 md:w-[1/3] bg-white rounded-2xl shadow-lg">
        <div class="lg:block w-1/2 h-full">
            <img src="{{ asset('assets/img/abc.jpg') }}" alt="Registration Image" class="w-[100%] h-[100%]">
        </div>
        <div class="w-full lg:w-1/2 px-4 sm:px-12">
            <h1 class="mb-4 text-xl font-semibold text-purple-600 dark:text-blue-700">Register Now</h1>
            <form action="/register" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="flex mb-4">
                    <div class="w-full md:w-8/12 mr-4">
                        <label class="block text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Name</span>
                            <input type="text" name="name"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                   placeholder="John Doe" required value="{{old('name')}}"/>
                        </label>
                    </div>
                    <div class="w-full md:w-4/12">
                        <label class="block text-sm">
                            <span class="text-gray-700 dark:text-gray-400">DOB</span>
                            <input type="date" name="dob"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"

                                   placeholder="10-20-2025" required/>
                        </label>
                    </div>
                </div>
                <div class="flex mb-4">
                    <div class="w-full md:w-8/12 mr-4">
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Email</span>
                            <input type="email" name="email"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"

                                   placeholder="example@mail.com" required value="{{old('email')}}"/>
                            <span class="text-xs text-red-600 dark:text-red-400">{{$errors->first('email')}}</span>
                        </label>
                    </div>
                    <div class="w-full md:w-4/12">
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Password</span>
                            <input type="password" name="password"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"

                                   placeholder="********" required/>
                            <span class="text-xs text-red-600 dark:text-red-400">{{$errors->first('password')}}</span>
                        </label>
                    </div>
                </div>
                <div class="flex mb-4">
                    <div class="w-full md:w-8/12 mr-4">
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Weight (kg)</span>
                            <input type="number" name="weight" min="1"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"

                                   placeholder="40" required/>
                        </label>
                    </div>
                    <div class="w-full md:w-4/12">
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Blood Group</span>
                            <select name="blood_group"
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                    required>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </label>
                    </div>
                </div>
                <div class="flex mb-4">
                    <div class="w-full md:w-8/12 mr-4">
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Gender</span>
                            <select name="gender"
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                    required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </label>
                    </div>
                    <div class="w-full md:w-4/12">
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Contact No.</span>
                            <input type="text" name="contact_no"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                   placeholder="03000000000" required/>
                        </label>
                    </div>
                </div>
                <div class="flex mb-4">
                    <div class="w-full md:w-8/12 mr-4">
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Register as</span>
                            <select name="role"
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                    required>
                                <option value="1">Donor</option>
                                <option value="2">Recipient</option>
                            </select>
                        </label>
                    </div>

                    <div class="w-full md:w-4/12">
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Profile Picture</span>
                        </label>
                        <div>
                            <input type="file" name="profile_pic" accept="image/*"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input">
                        </div>
                    </div>
                </div>

                <div class="flex mb-4">
                    <div class="w-full">
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Address</span>
                            <input type="text" name="address"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"

                                   placeholder="123 Street, City" required value="{{old('address')}}"/>
                        </label>
                    </div>
                </div>


                <!-- Register Button and Login Link -->
                <div class="flex justify-between mb-4">
                    <p class="text-sm">
                        <a class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:underline"
                           href="/login">Already have an account? Login</a>
                    </p>
                    <div class="flex justify-center">
                        <button type="submit"
                                class="w-full md:w-auto px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700">
                            Register
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@include('components.footer')



