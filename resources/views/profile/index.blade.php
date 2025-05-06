@extends('layouts.app')

@section('content')
    <div class="mt-8 flex items-center justify-center p-6">
        <div class="p-[2px] bg-gradient-to-r from-purple-300 via-pink-400 to-purple-600 rounded-2xl shadow-lg lg:w-1/2">

            <div class="bg-white rounded-2xl p-6 w-full">

                <!-- Title -->
                <h1 class="text-2xl font-semibold text-purple-600 dark:text-blue-700 mb-8">My Profile</h1>

                <div class="flex justify-center mb-8">
                    <img src="{{ asset(Auth::user()->profile_pic) }}" alt="Profile Picture" class="w-32 h-32 rounded-full object-cover">
                </div>

                <!-- Profile Details -->
                <div class="grid grid-cols-2 gap-6 text-gray-700 dark:text-gray-300 text-base">

                    <div><span class="font-semibold">Name:</span> <p class="inline">{{ Auth::user()->name }}</p></div>

                    <div><span class="font-semibold">Date of birth:</span> <p class="inline">{{ Auth::user()->dob }}</p></div>

                    <div><span class="font-semibold">Email:</span> <p class="inline">{{ Auth::user()->email }}</p></div>

                    <div><span class="font-semibold">Contact No:</span> <p class="inline">{{Auth::user()->contact_no}}</p></div>

                    <div><span class="font-semibold">Blood Group:</span> <p class="inline">{{ Auth::user()->blood_group }}</p></div>

                    <div><span class="font-semibold">Gender:</span> <p class="inline">{{ Auth::user()->gender}}</p></div>

                    <div><span class="font-semibold">Address:</span> <p class="inline">{{ Auth::user()->address}}</p></div>

                    <div><span class="font-semibold">City:</span> <p class="inline">{{ Auth::user()->location?->city ?? 'N/A' }}</p></div>
                    @if(in_array(Auth::user()->role, ['1', '0']))
                    <div><span class="font-semibold">Last Donation Date:</span> <p class="inline">{{ Auth::user()->last_donation_date?? 'N/A'}}</p></div>
                    <div><span class="font-semibold">Weight:</span> <p class="inline">{{ Auth::user()->weight?? 'N/A'}}</p></div>
                    @endif
                </div>

                <!-- Buttons -->
                <div class="flex justify-end mt-10 space-x-4">
                    <a href="{{ route('profile.edit') }}"
                       class="px-6 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400">
                        Edit
                    </a>
                    <button
                        onclick="window.location.href='/home'"
                        type="reset" class="w-20 md:w-auto px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400">
                        Cancel
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection
