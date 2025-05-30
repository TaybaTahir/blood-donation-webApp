@extends('layouts.app')
@extends('components.errorMsg')

@section('content')

    <div class="mt-8 flex items-center justify-center p-6">
        <div class="w-[70%] overflow-hidden">

            <!-- Form Container -->
            <div class="bg-white shadow-xl border rounded-xl p-8 sm:p-12">

                <!-- Title -->
                <h1 class="text-2xl font-semibold text-purple-600 dark:text-blue-700 mb-4">Donate Now</h1>

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Form Start -->
                <form action="{{ route('donate.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">

                        <!-- Full Name -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Name</label>
                            <input type="text" name="name" placeholder="Tayba" required value="{{ old('name', Auth::user()->name) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $errors->first('name') }}</span>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Email</label>
                            <input type="email" name="email" placeholder="abc@gmail.com" required value="{{ old('email', Auth::user()->email) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $errors->first('email') }}</span>
                        </div>

                        <!-- Phone Number -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Phone Number</label>
                            <input type="tel" name="contact_no" placeholder="03000000000" required value="{{ old('contact_no', Auth::user()->contact_no) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $errors->first('contact_no') }}</span>
                        </div>

                        <!-- Blood Type -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Blood Type</label>
                            <select name="blood_type" required
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">
                                <option value="">Select Blood Type</option>
                                    <option value="A+" {{ old('blood_group', Auth::user()->blood_group) == 'A+' ? 'selected' : '' }}>A+</option>
                                    <option value="A-" {{ old('blood_group', Auth::user()->blood_group) == 'A-' ? 'selected' : '' }}>A-</option>
                                    <option value="B+" {{ old('blood_group', Auth::user()->blood_group) == 'B+' ? 'selected' : '' }}>B+</option>
                                    <option value="B-" {{ old('blood_group', Auth::user()->blood_group) == 'B-' ? 'selected' : '' }}>B-</option>
                                    <option value="O+" {{ old('blood_group', Auth::user()->blood_group) == 'O+' ? 'selected' : '' }}>O+</option>
                                    <option value="O-" {{ old('blood_group', Auth::user()->blood_group) == 'O-' ? 'selected' : '' }}>O-</option>
                                    <option value="AB+" {{ old('blood_group', Auth::user()->blood_group) == 'AB+' ? 'selected' : '' }}>AB+</option>
                                    <option value="AB-" {{ old('blood_group', Auth::user()->blood_group) == 'AB-' ? 'selected' : '' }}>AB-</option>
                            </select>
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $errors->first('blood_type') }}</span>
                        </div>

                        <!-- Age -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Age</label>
                            <input type="date" name="dob" min="18" max="65" required value="{{ old('dob', Auth::user()->dob) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
                            <p class="text-xs text-gray-500 dark:text-gray-400">Donors must be between 18–65 years old.</p>
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $errors->first('age') }}</span>
                        </div>

                        <!-- Weight -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Weight (kg)</label>
                            <input type="number" name="weight" min="45" placeholder="45" required value="{{ old('weight', Auth::user()->weight) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $errors->first('weight') }}</span>
                        </div>

                        <!-- City -->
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

                        <!-- Last Donation Date -->
                        <div class="mb-3">
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-400">Last Donation Date</label>
                            <input type="date" name="last_donation_date" value="{{ old('last_donation_date',Auth::user()->last_donation_date) }}"
                                   class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 form-input dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">
                        </div>

                        <!-- Health Confirmation -->
                        <div class="mb-3 col-span-2">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="health_confirmed" required
                                       class="rounded border-gray-300 text-purple-600 shadow-sm focus:ring-purple-500" />
                                <span class="ml-2 text-gray-700 dark:text-gray-300">I confirm that I am in good health and eligible to donate blood.</span>
                            </label>
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $errors->first('health_confirmed') }}</span>
                        </div>

                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end mt-6">
                        <button type="submit" class="w-20 mr-6 md:w-auto px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400">
                            Submit
                        </button>
                        <button
                            onclick="window.location.href='/home'"
                            type="reset" class="w-20 md:w-auto px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
