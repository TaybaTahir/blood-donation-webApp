@extends('layouts.app')
@section('content')
    <div class="mt-4 flex items-center justify-center p-6">
        <div class="p-[2px] bg-gradient-to-r from-purple-300 via-pink-400 to-purple-600 rounded-2xl shadow-lg lg:w-1/2">

            <div class="bg-white rounded-2xl p-6 w-full">

                <h1 class="text-2xl font-semibold text-purple-600 dark:text-blue-700 mb-4">Edit Profile</h1>

                <form action="{{route('profile.update')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="w-full md:w-4/12">
                        <div class="flex justify-center items-center space-x-6">
                            <img src="{{ asset(Auth::user()->profile_pic) }}"
                                 alt="Profile Photo"
                                 class="w-32 h-32 rounded-full object-cover shadow-md border-2 border-purple-400">

                            <input type="file" name="profile_pic" accept="image/*"
                                   class="block w-[50%] text-sm text-black file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-black file:text-white hover:file:bg-gray-800 mt-1 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-400">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Name</label>
                            <input type="text" name="name" placeholder="John Doe"  value="{{ old('name', Auth::user()->name) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"/>
                            <span class="text-xs text-red-600 dark:text-red-400">{{$errors->first('name')}}</span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">DOB</label>
                            <input type="date" name="dob" value="{{ old('dob', optional(Auth::user()->dob)->format('Y-m-d')) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"/>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Contact No.</label>
                            <input type="text" name="contact_no" value="{{ old('contact_no', Auth::user()->contact_no) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="03000000000" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Blood Group</label>
                            <select name="blood_group"
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" >
                                <option value="A+" {{ old('blood_group', Auth::user()->blood_group) == 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A-" {{ old('blood_group', Auth::user()->blood_group) == 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ old('blood_group', Auth::user()->blood_group) == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ old('blood_group', Auth::user()->blood_group) == 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="O+" {{ old('blood_group', Auth::user()->blood_group) == 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ old('blood_group', Auth::user()->blood_group) == 'O-' ? 'selected' : '' }}>O-</option>
                                <option value="AB+" {{ old('blood_group', Auth::user()->blood_group) == 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ old('blood_group', Auth::user()->blood_group) == 'AB-' ? 'selected' : '' }}>AB-</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Gender</label>
                            <select name="gender"
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" >
                                <option value="Male" {{ old('gender', Auth::user()->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', Auth::user()->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                        @if(Auth::user()->role == 1 || Auth::user()->role == 0)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Weight</label>
                            <input type="number" name="weight" value="{{ old('weight', Auth::User()->weight) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="123 Street, City">
                        </div>
                        @endif
                        <div class="w-full md:w-1/3">
                            <label class="block text-sm">
                                <span class="text-gray-700 dark:text-gray-400">City</span>
                                @php
                                    $cities = App\Models\Location::all();
                                @endphp
                                <div class="relative">
                                    <select name="location_id"
                                            class="block w-full mt-1 text-sm appearance-none dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input pr-10">
                                        <option value="">Select City</option>
                                        @foreach($cities as $city)
                                            <option value="{{ $city->id }}"
                                                {{ old('location_id', Auth::User()->location_id) == $city->id ? 'selected' : '' }}>
                                                {{ $city->city }}
                                            </option>

                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.939l3.71-3.71a.75.75 0 011.08 1.04l-4.24 4.25a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @if(Auth::user()->role == 1 || Auth::user()->role == 0)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Last Donation Date</label>
                            <input type="date" name="last_donation_date" value="{{ old('last_donation_date', optional(Auth::user()->last_donation_date)->format('Y-m-d')) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="123 Street, City">
                        </div>
                        @endif
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Address</label>
                            <input type="text" name="address" value="{{ old('address', Auth::user()->address) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="123 Street, City">
                        </div>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit"
                                class="w-20 mr-4 md:w-auto px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400">
                            Update
                        </button>
                        <button  onclick="window.location.href='/profile'"
                                class="w-20 md:w-auto px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
@endsection
