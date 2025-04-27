@extends('layouts.app')
@section('content')
    <div class="mt-16 flex items-center justify-center p-6">
        <div class="w-[80%] overflow-hidden">

            <!-- Form Container -->
            <div class="bg-white shadow-sm rounded-xl p-8 sm:p-12">

                <!-- Title -->
                <h1 class="text-2xl font-semibold text-purple-600 dark:text-blue-700 mb-4">Edit Profile</h1>

                <form action="{{route('profile.update')}}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Name</label>
                            <input type="text" name="name" placeholder="John Doe" required value="{{ old('name', Auth::user()->name) }}""
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"/>
                            <span class="text-xs text-red-600 dark:text-red-400">{{$errors->first('name')}}</span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">DOB</label>
                            <input type="date" name="age" value="{{ old('dob', Auth::user()->dob) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" required/>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Contact
                                No.</label>
                            <input type="text" name="contact_no" value="{{ old('contact_no', Auth::user()->contact_no) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"                                   placeholder="03000000000" required/>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Blood
                                Group</label>
                            <select name="blood_group" value="{{ old('blood_group', Auth::user()->blood_group) }}"
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" required>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Gender</label>
                            <select name="gender" value="{{ old('gender', Auth::user()->gender) }}"
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Address</label>
                            <input type="text" name="address" value="{{ old('address', Auth::user()->address) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="123 Street, City" required>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end mt-6">
                        <button type="submit"
                            class="w-20 mr-4 md:w-auto px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400">
                            Update
                        </button>
                        <button type="button" onclick="window.location.href='/profile'"
                                class="w-20 md:w-auto px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400">
                            Cancel
                        </button>

                    </div>
                </form>
            </div>
        </div>
@endsection
