<form action="/register" method="POST">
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
                <input type="date" name="age"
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
    </div>

    <div class="flex mb-4">
        <div class="w-full md:w-4/12">
            <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">Password</span>
                <input type="password" name="password"
                       class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"

                       placeholder="********" required/>
                <span class="text-xs text-red-600 dark:text-red-400">{{$errors->first('password')}}</span>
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
        <div class="w-full">
            <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">Address</span>
                <input type="text" name="address"
                       class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"

                       placeholder="123 Street, City" required value="{{old('address')}}"/>
            </label>
        </div>
    </div>
</form>
