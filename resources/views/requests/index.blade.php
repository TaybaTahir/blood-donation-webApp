@extends('layouts.app')
@section('content')
    <div x-data="{ isModalOpen: false,selectedRequest: {}, selectedDonors: [] }">
    <div class="mt-16 mx-auto p-6 w-[95%] shadow-xs mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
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
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($requests as $request)
                    <tr
                        class="hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer text-gray-700 dark:text-gray-400"
                        @click="selectedRequest = {{ json_encode($request) }};
            selectedDonors = {{ json_encode($request->donors) }};
            isModalOpen = true;"
                    >                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->name}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->blood_group}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->needed_by}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->urgency}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->required_units}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $st = strtolower($request->status ?? 'pending');
                                $classes = [
                                  'pending'  => 'text-red-600 bg-red-200',
                                  'donated' => 'text-green-600 bg-green-200',
                                  'partial' => 'text-blue-600 bg-blue-200',
                                ];
                            @endphp
                            <span class="font-medium px-2 py-1 rounded-xl {{ $classes[$st] ?? '' }}">
                                {{ ucfirst($request->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div>
                                <form action="{{ route('requests.destroy', $request->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray"
                                        aria-label="Delete"
                                    >
                                        <svg
                                            class="w-5 h-5"
                                            aria-hidden="true"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                clip-rule="evenodd"
                                            ></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end mt-4">
                {{ $requests->links('vendor.pagination.paginate') }}
            </div>
        </div>
    </div>
        <div
            x-show="isModalOpen"
            x-transition
            class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-50"
        >
            <div
                x-show="isModalOpen"
                x-transition
                @click.away="isModalOpen = false"
                @keydown.escape.window="isModalOpen = false"
                class="bg-white dark:bg-gray-900 w-full max-w-lg mx-4 sm:mx-auto p-6 rounded-lg shadow-lg"
            >
                <div class="flex justify-between items-center border-b pb-2 mb-4">
                    <h3 class="text-xl font-semibold text-purple-700 dark:text-purple-300" x-text="selectedRequest.name"></h3>
                    <button @click="isModalOpen = false" class="text-gray-400 hover:text-purple-600 text-xl">✖</button>
                </div>
                @php
                    $st = strtolower($request->status ?? 'pending');
                    $classes = [
                      'pending'  => 'text-red-600 bg-red-200',
                      'donated' => 'text-green-600 bg-green-200',
                      'partial' => 'text-blue-600 bg-blue-200',
                    ];
                @endphp
                <div class="grid grid-cols-2 gap-4 text-sm text-gray-700 dark:text-gray-200">
                    <div><span class="font-semibold">Blood Group:</span> <p class="inline" x-text="selectedRequest.blood_group"></p></div>
                    <div><span class="font-semibold">Needed Date:</span> <p class="inline" x-text="selectedRequest.needed_by"></p></div>
                    <div><span class="font-semibold">Urgency:</span> <p class="inline" x-text="selectedRequest.urgency"></p></div>
                    <div><span class="font-semibold">Contact No.:</span> <p class="inline"x-text="selectedRequest.contact_no"></p></div>
                    <div><span class="font-semibold">Reason:</span> <p class="inline" x-text="selectedRequest.reason"></p></div>
                    <div><span class="font-semibold">Required Units:</span> <p class="inline" x-text="selectedRequest.required_units"></p></div>
                    <div><span class="font-semibold">Location:</span> <p class="inline" x-text="selectedRequest.location"></p></div>
                    <div><span class="font-semibold">Status:</span>
                        <p
                            class="inline text-white px-2 py-1 rounded-xl"
                            x-text="selectedRequest.status"
                            :class="{
                                'text-red-600 bg-red-200': selectedRequest.status === 'pending',
                                'text-green-600 bg-green-200': selectedRequest.status === 'donated',
                                'text-blue-600 bg-blue-200': selectedRequest.status === 'partial'
                            }">
                        </p>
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
                                <div><span class="font-semibold">Email:</span> <p class="inline" x-text="donor.email"></p></div>
                                <div><span class="font-semibold">Contact no:</span> <p class="inline" x-text="donor.contact_no"></p></div>
                                <div><span class="font-semibold">Status:</span>
                                    <p class="inline px-2 py-1 rounded-xl"
                                       :class="
                                       {'text-yellow-600 bg-yellow-200': donor.pivot.status === 'pending',
                                       'text-blue-600 bg-blue-200': donor.pivot.status === 'accepted',
                                       'text-green-600 bg-green-200': donor.pivot.status === 'donated',
                                        'text-red-600 bg-red-200': donor.pivot.status === 'rejected'}"
                                       x-text="donor.pivot.status">
                                    </p>
                                </div>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

        </div>
@endsection
