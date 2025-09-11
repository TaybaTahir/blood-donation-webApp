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
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($request->needed_by)->format('M d, Y h:i A') }}</td>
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
