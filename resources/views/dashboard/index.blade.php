@extends('layouts.app')
@section('content')
    @if(Auth::user() && Auth::user()->role == '0')
        <div class="ml-4 mr-4">
            <div class="grid gap-6 mb-8 mt-16 md:grid-cols-2 xl:grid-cols-4">
                <!-- Card -->
                <div class="flex w-full items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                    <div
                        class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Donors</p>
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $totalDonors }}</p>
                    </div>
                </div>
                <!-- Card -->
                <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                    <div
                        class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Male Donors</p>
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $maleDonors }}
                        </p>
                    </div>
                </div>
                <!-- Card -->
                <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                    <div
                        class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Female Donors</p>
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $femaleDonors }}
                        </p>
                    </div>
                </div>
                <!-- Card -->
                <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                    <div
                        class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Recipients</p>
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $totalRecipients }}
                        </p>
                    </div>
                </div>
                <!-- Card -->
                <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                    <div
                        class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Male Recipients</p>
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $maleRecipients }}
                        </p>
                    </div>
                </div>
                <!-- Card -->
                <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                    <div
                        class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Female Recipients</p>
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $femaleRecipients }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @elseif(Auth::user() && Auth::user()->role == '1')
        <div class="mt-16 flex items-center justify-center bg-gray-50">
            <div class="mx-8 w-[60%] bg-gradient-to-r from-purple-100 via-pink-100 to-purple-50 rounded-xl shadow-lg p-6 flex items-center">

                <div class="flex-grow">
                    <p class="text-md text-gray-700 italic mt-1 text-center">
                <span class="text-xl font-semibold text-purple-800">
                    Welcome, {{ Auth::user()->name }}
                </span><br>
                        One donation can save up to 3 lives! Donate now to save lives.
                    </p>
                </div>

{{--                <div>--}}
{{--                    <form method="POST" action="{{route('donated')}}">--}}
{{--                        @csrf--}}
{{--                        <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">--}}
{{--                            Donated--}}
{{--                        </button>--}}
{{--                    </form>--}}
{{--                </div>--}}
            </div>
        </div>
        <h2>Accepted Blood Requests</h2>

        @foreach (auth()->user()->requestsReceived->where('pivot.status', 'accepted') as $request)
            <div class="border p-4 mb-3">
                <p><strong>Recipient:</strong> {{ $request->name }}</p>
                <p><strong>Blood Group:</strong> {{ $request->blood_group }}</p>
                <p><strong>Needed By:</strong> {{ $request->needed_by }}</p>

                <form action="{{ route('donation.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="request_id" value="{{ $request->id }}">
                    <button type="submit" class="bg-purple-600 text-white px-3 py-1">Donated</button>
                </form>
            </div>
        @endforeach

        {{--        <div class="mt-16 ml-4 w-full shadow-xs mr-4 mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">--}}
{{--            <div class="overflow-auto">--}}
{{--                <table class="w-full text-sm">--}}
{{--                    <thead class="bg-purple-600 text-white sticky top-0 z-10">--}}
{{--                    <tr class="text-xs font-semibold tracking-wide text-left  text-white bg-purple-600  uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">--}}
{{--                                <th class="px-4 py-3">Name</th>--}}
{{--                                <th class="px-4 py-3">Weight</th>--}}
{{--                                <th class="px-4 py-3">Blood Group</th>--}}
{{--                                <th class="px-4 py-3">Last Donation Date</th>--}}
{{--                                <th class="px-4 py-3">Donation Status</th>--}}
{{--                            </tr>--}}
{{--                            </thead>--}}
{{--                            <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">--}}
{{--                            <tr class="text-gray-700 dark:text-gray-400">--}}
{{--                                <td class="px-4 py-3">--}}
{{--                                    <div class="flex items-center text-sm">--}}
{{--                                        {{Auth()->user()->name }}--}}
{{--                                    </div>--}}
{{--                                </td>--}}
{{--                                <td class="px-4 py-3 text-sm">--}}
{{--                                    {{ Auth()->user()->weight ?? 'N/A' }}--}}
{{--                                </td>--}}
{{--                                <td class="px-4 py-3 text-sm">--}}
{{--                                    {{ Auth()->user()->blood_group ?? 'N/A' }}--}}
{{--                                </td>--}}
{{--                                <td class="px-4 py-3 text-sm">--}}
{{--                                    {{ $donor?->donation_date ? \Carbon\Carbon::parse($donor->donation_date)->format('d M Y') : 'N/A' }}--}}
{{--                                </td>--}}
{{--                                <td class="px-4 py-3 text-sm">--}}
{{--                                    {{ $donor?->status ?? 'N/A' }}--}}
{{--                                </td>--}}
{{--                            </tr>--}}
{{--                            </tbody>--}}
{{--                        </table>--}}
{{--            </div>--}}
{{--        </div>--}}

    @elseif(Auth::user() && Auth::user()->role == '2')
        <div class="mt-16 flex items-center justify-center bg-gray-50">
            <div
                class="bg-gradient-to-r from-purple-100 via-pink-100 to-purple-50 rounded-xl shadow-lg p-6 flex
                items-center space-x-4">
                <div>
                    <h2 class="text-xl font-semibold text-purple-800 text-center">
                        Welcome, {{ Auth::user()->name }} </h2>
                    <p class="text-sm text-gray-700 italic mt-1 text-center">"One donation can save up to 3 lives!
                        Donate Now to save lives "</p>
                </div>
            </div>
        </div>

    @endif
@endsection
