@extends('layouts.app')
@section('content')
    <div
        x-data="{
        isModalOpen: false,
        cancelModalOpen: false,
        cancelRequestId: null,
        cancelDonorId: null,
        cancelType: null,
        selectedRequest: {},
        selectedDonors: []
    }"
    >
        <div class="flex justify-end">
            @if(isset($requests) && $requests->count())
                @foreach($requests as $request)
                    @if($request->can_remind && !in_array($request->status, ['cancelled','closed','rejected']))
                        <form action="{{ route('requests.remind', $request->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="text-white bg-purple-600 p-3 rounded-lg hover:bg-purple-700">
                                Remind Donors
                            </button>
                        </form>
                    @endif
                @endforeach
            @endif
        </div>

        <div class="mt-16 mx-auto p-6 w-[95%] shadow-xs mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md">
            <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Requests</h2>

            <div class="overflow-x-auto">
                <table class="w-full overflow-x-auto">
                    <thead class="bg-purple-600 text-white sticky top-0 z-10 whitespace-nowrap">
                    <tr class="text-[12px] font-semibold tracking-wide text-left uppercase border-b bg-purple-600 text-white dark:border-gray-700 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Blood Group</th>
                        <th class="px-4 py-3">Needed Date</th>
                        <th class="px-4 py-3">Urgency</th>
                        <th class="px-4 py-3">Required Units</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @foreach($requests as $request)
                        <tr
                            class="hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer text-gray-700 dark:text-gray-400"
                            @click.stop="
                            selectedRequest = {{ Js::from($request) }};
                            selectedDonors = {{ Js::from($request->donors) }};
                            isModalOpen = true;
                        "
                        >
                            <td class="px-4 py-3">{{ $request->name }}</td>
                            <td class="px-4 py-3">{{ $request->blood_group }}</td>
                            <td class="px-4 py-3">{{ $request->needed_by }}</td>
                            <td class="px-4 py-3">{{ $request->urgency }}</td>
                            <td class="px-4 py-3">{{ $request->required_units }}</td>
                            <td class="px-4 py-3 space-y-1">
                                <div class="flex space-x-2">
                                    {{-- Hard Delete (optional) --}}
                                    <form action="{{ route('requests.destroy', $request->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="flex items-center px-2 py-2 text-sm font-medium text-purple-600 rounded-lg dark:text-gray-400 hover:text-purple-800 focus:outline-none"
                                            aria-label="Delete"
                                        >
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                      d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002
                                                 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1
                                                 1 0 0011 2H9zM7 8a1 1 0 012
                                                 0v6a1 1 0 11-2 0V8zm5-1a1
                                                 1 0 00-1 1v6a1 1 0 102
                                                 0V8a1 1 0 00-1-1z"
                                                      clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </form>
                                    @if($request->status == 'pending' || $request->status == 'accepted')
                                        <button
                                            type="button"
                                            class="flex items-center px-2 py-2 text-sm font-medium text-purple-600 rounded-lg dark:text-gray-400 hover:text-purple-800 focus:outline-none"
                                            @click.stop="
                                            cancelModalOpen = true;
                                            cancelType = 'full';
                                            cancelRequestId = {{ json_encode($request->id) }};
                                            cancelDonorId = null;
                                        "
                                        >
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M6.225 4.811a1 1 0 00-1.414 1.414L8.586 10l-3.775 3.775a1 1 0 101.414 1.414L10 11.414l3.775 3.775a1 1 0 001.414-1.414L11.414 10l3.775-3.775a1 1 0 00-1.414-1.414L10 8.586 6.225 4.811z"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="mt-4 flex justify-end">
                    {{ $requests->links('vendor.pagination.paginate') }}
                </div>
            </div>
        </div>

        {{-- Request Detail Modal --}}
        <div
            x-show="isModalOpen"
            x-transition
            class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-50"
        >
            <div
                @click.away="isModalOpen = false"
                @keydown.escape.window="isModalOpen = false"
                class="bg-white dark:bg-gray-900 w-full max-w-lg mx-4 sm:mx-auto p-6 rounded-lg shadow-lg"
            >
                <div class="flex justify-between items-center border-b pb-2 mb-4">
                    <h3 class="text-xl font-semibold text-purple-700 dark:text-purple-300" x-text="selectedRequest.name"></h3>
                    <button @click="isModalOpen = false" class="text-gray-400 hover:text-purple-600 text-xl">✖</button>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm text-gray-700 dark:text-gray-200">
                    <div><span class="font-semibold">Blood Group:</span> <p class="inline" x-text="selectedRequest.blood_group"></p></div>
                    <div><span class="font-semibold">Needed Date:</span> <p class="inline" x-text="selectedRequest.needed_by"></p></div>
                    <div><span class="font-semibold">Urgency:</span> <p class="inline" x-text="selectedRequest.urgency"></p></div>
                    <div><span class="font-semibold">Contact No.:</span> <p class="inline" x-text="selectedRequest.contact_no"></p></div>
                    <div><span class="font-semibold">Reason:</span> <p class="inline" x-text="selectedRequest.reason"></p></div>
                    <div><span class="font-semibold">Required Units:</span> <p class="inline" x-text="selectedRequest.required_units"></p></div>
                    <div><span class="font-semibold">Location:</span> <p class="inline" x-text="selectedRequest.location"></p></div>
                    <div>
                        <span class="font-semibold">Status:</span>
                        <p
                            class="inline px-2 py-1 rounded-xl"
                            x-text="selectedRequest.status"
                            :class="{
                            'text-red-600 bg-red-200': selectedRequest.status === 'pending',
                            'text-green-600 bg-green-200': selectedRequest.status === 'donated',
                            'text-blue-600 bg-blue-200': selectedRequest.status === 'partial',
                            'text-orange-600 bg-orange-200': selectedRequest.status === 'cancelled',
                            'text-gray-700 bg-gray-300': selectedRequest.status === 'closed'
                        }"
                        ></p>
                    </div>
                </div>
                <div class="mt-6 border-t pt-4">
                    <h4 class="text-md font-semibold text-purple-600 dark:text-purple-300 mb-2">Donors</h4>
                    <template x-if="selectedDonors.length === 0">
                        <p class="text-sm text-gray-500 dark:text-gray-400">No donors yet.</p>
                    </template>
                    <ul class="space-y-3">
                        <template x-for="donor in selectedDonors" :key="donor.id">
                            <li class="border p-3 rounded bg-gray-50 dark:bg-gray-800">
                                <div><span class="font-semibold">Name:</span> <p class="inline" x-text="donor.name"></p></div>
                                <div><span class="font-semibold">Blood Group:</span> <p class="inline" x-text="donor.blood_group"></p></div>
                                <div><span class="font-semibold">Email:</span> <p class="inline" x-text="donor.email"></p></div>
                                <div><span class="font-semibold">Contact no:</span> <p class="inline" x-text="donor.contact_no"></p></div>
                                <div>
                                    <span class="font-semibold">Status:</span>
                                    <p
                                        class="inline px-2 py-1 rounded-xl"
                                        :class="{
                                        'text-yellow-600 bg-yellow-200': donor.pivot.status === 'pending',
                                        'text-blue-600 bg-blue-200': donor.pivot.status === 'accepted',
                                        'text-green-600 bg-green-200': donor.pivot.status === 'donated',
                                        'text-red-600 bg-red-200': donor.pivot.status === 'rejected',
                                        'text-orange-600 bg-orange-200': donor.pivot.status === 'cancelled',
                                        'text-gray-700 bg-gray-300': donor.pivot.status === 'closed'
                                    }"
                                        x-text="donor.pivot.status"
                                    ></p>
                                </div>
                                <div class="flex justify-end">
                                    <template x-if="donor.pivot.status == 'pending' || donor.pivot.status == 'accepted'">
                                        <button
                                            type="button"
                                            @click.stop="
                                            cancelModalOpen = true;
                                            cancelType = 'donor';
                                            cancelRequestId = selectedRequest.id;
                                            cancelDonorId = donor.id;
                                        "
                                            class="mt-2 bg-purple-600 text-white px-3 py-1 rounded hover:bg-purple-700"
                                        >
                                            Cancel Request
                                        </button>
                                    </template>
                                </div>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Cancel confirmation modal --}}
        <div
            x-show="cancelModalOpen"
            x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
        >
            <div
                @click.away="cancelModalOpen = false"
                class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow-lg w-full max-w-md"
            >
                <h3 class="text-lg font-semibold text-purple-600 mb-4" x-text="cancelType === 'full' ? 'Cancel Full Blood Request' : 'Cancel for Selected Donor'"></h3>
                <form method="POST"
                      :action="cancelType === 'full'
                    ? '/blood-requests/' + cancelRequestId + '/cancel'
                    : '/blood-requests/' + cancelRequestId + '/donors/' + cancelDonorId + '/cancel'">
                    @csrf
                    <textarea
                        name="cancel_reason"
                        class="w-full p-2 border-gray-300 rounded-lg shadow-sm focus:ring-purple-600 focus:border-purple-600 dark:bg-gray-800 dark:text-white"
                        rows="3"
                        placeholder="Write reason here..."
                        required
                    ></textarea>
                    <div class="mt-4 flex justify-end space-x-4">
                        <button
                            type="button"
                            @click="cancelModalOpen = false"
                            class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800"
                        >
                            Close
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg bg-purple-600 text-white hover:bg-purple-700"
                        >
                            Confirm Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
