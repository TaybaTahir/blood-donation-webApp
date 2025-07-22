@php use App\Models\Donation; @endphp
@extends('layouts.app')
@section('content')
    @if(Auth::user() && Auth::user()->role == '0')
        @include('components.errorMsg')
        <div class="mx-auto">
            <div class="grid gap-4 mb-8 mt-16 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6">
                <!-- Card -->
                <div class="flex w-full items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
                    <div
                        class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="mb-2 text-xm font-medium text-gray-600 dark:text-gray-400">Total Donors</p>
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $totalDonors }}</p>
                    </div>
                </div>
                <!-- Card -->
                <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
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
                <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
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
                <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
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
                <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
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
                <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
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
            <div class="grid gap-4 mb-8 mt-16 grid-cols-1 lg:grid-cols-2">
                <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
                    <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                        Total Requests
                    </h4>
                    <canvas id="totalChart" class="w-full h-full"></canvas>
                </div>
                <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
                    <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                        Pending Requests
                    </h4>
                    <canvas id="pendingChart" class="w-full h-full"></canvas>
                </div>
                <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
                    <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                        Accepted Requests
                    </h4>
                    <canvas id="acceptedChart" class="w-full h-full"></canvas>
                </div>
                <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
                    <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                        Rejected Requests
                    </h4>
                    <canvas id="rejectedChart" class="w-full h-full"></canvas>
                </div>
                <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
                    <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                        Total Donations
                    </h4>
                    <canvas id="donationCounts" class="w-full h-full"></canvas>
                </div>
                <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
                    <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                        Recipient Approval Requests
                    </h4>
                    <canvas id="regularApprovalChart" class="w-full" height="230vh"></canvas>
                </div>

            </div>


            <script>
                window.chartTotal = {!! json_encode($total) !!};
                window.chartPending = {!! json_encode($pending) !!};
                window.chartAccepted = {!! json_encode($accepted) !!};
                window.chartRejected = {!! json_encode($rejected) !!};
                window.chartDonations = {!! json_encode($totalDonations) !!};
                window.regularApprovalChartData = {!! json_encode($dailyRegularApprovals) !!}; // ✅
            </script>
            </div>


    @elseif(Auth::user() && Auth::user()->role == '1')
        @include('components.errorMsg')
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
            </div>
        </div>
    <div class="mt-16 mx-8 p-6 w-[95%] shadow-xs mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                 <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">
                     Accepted Blood Requests
                 </h2>
                 <div class="overflow-x-auto">
                     <table class="min-w-full text-sm">
                         <thead class="bg-purple-600 text-white sticky top-0 z-10">
                         <tr class="text-xs font-semibold tracking-wide text-left  text-white bg-purple-600  uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                             <th class="px-4 py-3">Recipient</th>
                             <th class="px-4 py-3">Blood Group</th>
                             <th class="px-4 py-3">Contact no.</th>
                             <th class="px-4 py-3">Hospital</th>
                             <th class="px-4 py-3">Needed By</th>
                             <th class="px-4 py-3">Status</th>
                             <th class="px-4 py-3">Action</th>
                         </tr>
                         </thead>
                         <tbody class="bg-white divide-y">
                         @php
                             $requests = auth()->user()->requestsReceived->filter(function ($req) {
                                 return in_array($req->pivot->status, ['accepted', 'donated']);
                             });
                         @endphp

                         @forelse($requests as $request)
                             @php
                                 $pivotStatus = $request->pivot->status;

                                 $donation = \App\Models\Donation::where('donor_id', auth()->id())
                                     ->where('blood_request_id', $request->id)
                                     ->first();
                             @endphp
                             @if(in_array($pivotStatus, ['accepted', 'donated']))

                             <tr>
                                 <td class="px-4 py-3">{{ $request->name }}</td>
                                 <td class="px-4 py-3">{{ $request->blood_group }}</td>
                                 <td class="px-4 py-3">{{ $request->contact_no }}</td>
                                 <td class="px-4 py-3">{{ $request->hospital }}</td>
                                 <td class="px-4 py-3">{{ $request->needed_by }}</td>
                                 <td class="px-4 py-3">
            <span class="px-2 py-1 rounded-xl
                {{ $pivotStatus === 'donated' ? 'text-green-600 bg-green-200' : 'text-yellow-600 bg-yellow-200' }}">
                {{ ucfirst($pivotStatus) }}
            </span>
                                 </td>
                                 <td class="px-4 py-3">
                                     @if($donation && $donation->donor_confirmed_at)
                                         <span class="text-green-600">Already Donated</span>
                                     @else
                                         <form action="{{ route('donation.store') }}" method="POST">
                                             @csrf
                                             <input type="hidden" name="request_id" value="{{ $request->id }}">
                                             <button class="px-3 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                                                 Donated
                                             </button>
                                         </form>
                                     @endif
                                 </td>
                             </tr>
                             @endif
                         @empty
                             <tr>
                                 <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                                     No accepted or donated requests found.
                                 </td>
                             </tr>
                         @endforelse
                         </tbody>
                     </table>
                 </div>
             </div>
    @elseif(Auth::user() && Auth::user()->role == '2')
        @include('components.errorMsg')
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
            </div>
        </div>

        <div class="mt-16 mx-8 p-6 w-[95%] shadow-xs mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Request Accepted Donors</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                                <thead class="bg-purple-600 text-white sticky top-0 z-10">
                            <tr class="text-xs font-semibold tracking-wide text-left  text-white bg-purple-600  uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                <th class="px-4 py-3">Donor Name</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Contact no</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Action</th>
                            </tr>
                        </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y dark:divide-gray-700">
                            @foreach(Auth::user()->bloodRequests as $request)
                                @foreach($request->donors->filter(function($donor) {
                                    return in_array($donor->pivot->status, ['accepted', 'donated']);
                                }) as $donor)
                                    <tr>
                                        <td class="px-4 py-3">{{ $donor->name }}</td>
                                        <td class="px-4 py-3">{{ $donor->email }}</td>
                                        <td class="px-4 py-3">{{ $donor->contact_no }}</td>
                                        <td class="px-4 py-3">
                                        <div class="flex items-center text-sm">
                                                    <span class="text-yellow-600 bg-yellow-200 py-1 px-2 rounded-xl font-semibold capitalize">{{ $donor->pivot->status }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            @php
                                                $donation = \App\Models\Donation::where('recipient_id',  auth()->id())
                                                    ->where('blood_request_id', $request->id)
                                                    ->where('donor_id', $donor->id)
                                                    ->first();
                                            @endphp

                                        @if($donation && $donation->recipient_confirmed_at)
                                                <span class="text-sm text-green-600">Blood Received</span>

                                            @else
                                                <form action="{{ route('donation.markReceived') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="donor_id" value="{{ $donor->id }}">
                                                    <input type="hidden" name="request_id" value="{{ $request->id }}">
                                                    <button type="submit"
                                                            class="flex items-center justify-between px-3 py-2 text-sm font-medium leading-5 text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:shadow-outline-gray">
                                                        Received
                                                    </button>
                                                </form>
                                            @endif


                                        </td>

                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
        </div>
    @endif
@endsection
