@extends('layouts.app')
@section('content')
    <div class="mt-16 mx-auto p-6 w-full shadow-xs mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Donors</h2>
        <div class="overflow-x-auto">
            <table class="w-full overflow-x-auto">
                <thead class="bg-purple-600 text-white sticky top-0 z-10 whitespace-nowrap">
                <tr class="text-[12px] font-semibold tracking-wide text-left uppercase border-b bg-purple-600 text-white dark:border-gray-700 dark:text-gray-400 dark:bg-gray-800">
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">DOB</th>
                    <th class="px-4 py-3">Gender</th>
                    <th class="px-4 py-3">Weight</th>
                    <th class="px-4 py-3">Blood Group</th>
                    <th class="px-4 py-3">Address</th>
                    <th class="px-4 py-3">City</th>
                    <th class="px-4 py-3">Contact No.</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Last Donation</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y">
                @foreach($donors as $donor)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$donor->name}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$donor->dob}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$donor->gender}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$donor->weight}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$donor->blood_group}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$donor->address}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$donor->location->city}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$donor->contact_no}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$donor->email}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{ $donor->last_donation_date ?? 'N/A' }}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $st = strtolower($donor->status ?? 'pending');
                                $classes = [
                                  'pending'  => 'text-red-600 bg-red-200',
                                  'donated' => 'text-green-600 bg-green-200',
                                ];
                            @endphp
                            <span class="font-medium px-2 py-1 rounded-xl {{ $classes[$st] ?? '' }}">
                                {{ ucfirst($donor->status) }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-2 text-sm">
                                @can('edit donors')
                                <a
                                    href="{{ route('donor.edit', $donor->id)}}"
                                    class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray"
                                    aria-label="Edit"
                                >
                                    <svg
                                        class="w-5 h-5"
                                        aria-hidden="true"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"
                                        ></path>
                                    </svg>
                                </a>
                                @endcan
                                @can('delete donors')
                                <form action="{{ route('donor.destroy', $donor->id) }}" method="POST">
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
                                    @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
    <div class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end mt-4">
        {{ $donors->links('vendor.pagination.paginate') }}
    </div>

        </div>
    </div>
@endsection
