<div class="mt-16 flex items-center justify-center">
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
                                <span class="py-1 px-2 rounded-xl font-semibold capitalize
                                    {{ $donor->pivot->status === 'donated' ? 'text-green-600 bg-green-200' : 'text-yellow-600 bg-yellow-200' }}">
                                    {{ ucfirst($donor->pivot->status) }}
                                </span>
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
</div>

