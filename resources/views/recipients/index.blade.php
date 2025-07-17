@extends('layouts.app')
@section('content')
    <div class="mt-16 mx-8 p-6 w-[95%] shadow-xs mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Recipients</h2>
        <div class="overflow-auto">
            <table class="w-full text-sm">
                <thead class="bg-purple-600 text-white sticky top-0 z-10">
                <tr class="text-xs font-semibold tracking-wide text-left  text-white bg-purple-600  uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">DOB</th>
                    <th class="px-4 py-3">Gender</th>
                    <th class="px-4 py-3">Blood Group</th>
                    <th class="px-4 py-3">City</th>
                    <th class="px-4 py-3">Address</th>
                    <th class="px-4 py-3">Contact No.</th>
                    <th class="px-4 py-3">Reason</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Medical Report</th>
                    <th class="px-4 py-3">Approval Status</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($recipients as $recipient)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$recipient->name}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$recipient->dob}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$recipient->gender}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$recipient->blood_group}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$recipient->location->city}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$recipient->address}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$recipient->contact_no}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$recipient->reason}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$recipient->email}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if($recipient->medical_report)
                                <div class="flex items-center space-x-2 text-sm">
                                    <a href="{{ asset($recipient->medical_report) }}" target="_blank"
                                       class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray"
                                    >
                                        <svg class="w-5 h-5 text-purple-600 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 3C5 3 1.73 7.11 1 10c.73 2.89 4 7 9 7s8.27-4.11 9-7c-.73-2.89-4-7-9-7zm0 12a5 5 0 110-10 5 5 0 010 10z"/>
                                            <path d="M10 7a3 3 0 100 6 3 3 0 000-6z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ asset($recipient->medical_report) }}" download
                                       class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray"
                                    >
                                        <svg
                                            class="w-5 h-5 text-purple-600 dark:text-gray-400"
                                            aria-hidden="true"
                                            fill="currentColor"
                                            viewBox="0 -960 960 960"
                                        >
                                            <path d="M440-800v487L216-537l-56 57 320 320 320-320-56-57-224 224v-487h-80Z"/>
                                        </svg>
                                    </a>
                                </div>
                            @else
                                <div class="flex items-center text-sm">
                                    <h2 class="text-red-600">N/A</h2>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($recipient->needs_regular == '1')
                                <div class="flex items-center space-x-2 text-sm">
                                @if($recipient->approval_status === 'pending')
                                    {{-- Approve --}}
                                    <a href="{{ route('recipient.approve', $recipient->id) }}" title="Approve" class="text-green-600 hover:text-green-800">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 00-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    </a>

                                    {{-- Reject --}}
                                    <a href="{{ route('recipient.reject', $recipient->id) }}" title="Reject" class="text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9.293l4.95-4.95a1 1 0 111.414 1.414L11.414 10l4.95 4.95a1 1 0 01-1.414 1.414L10 11.414l-4.95 4.95a1 1 0 01-1.414-1.414L8.586 10 3.636 5.05a1 1 0 011.414-1.414L10 8.586z" clip-rule="evenodd"/>
                                        </svg>
                                    </a>
                                @else
                                    {{-- Show Status Badge --}}
                                    @php
                                        $st = strtolower($recipient->approval_status ?? 'pending');
                                        $badgeClass =[
                                            'approved' => 'bg-green-200 text-green-600',
                                            'rejected' => 'bg-red-200 text-red-600',
                                        ];
                                    @endphp
                                    <span class="font-medium px-2 py-1 rounded-xl {{ $badgeClass[$st] ?? '' }}">
                                        {{ ucfirst($recipient->approval_status) }}
                                    </span>
                                @endif
                            </div>
                            @else
                                <div class="flex items-center text-sm">
                                    <h2 class="text-red-600">N/A</h2>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $st = strtolower($recipient->status ?? 'pending');
                                $classes = [
                                  'pending'  => 'text-red-600 bg-red-200',
                                  'received' => 'text-green-600 bg-green-200',
                                ];
                            @endphp
                            <span class="font-medium px-2 py-1 rounded-xl {{ $classes[$st] ?? '' }}">
                                {{ ucfirst($recipient->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-2 text-sm">
                                <a
                                    href="{{ route('recipient.edit', $recipient->id)}}"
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
                                <form action="{{ route('recipient.destroy', $recipient->id) }}" method="POST">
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
                {{ $recipients->links('vendor.pagination.paginate') }}
            </div>
        </div>
    </div>
@endsection
