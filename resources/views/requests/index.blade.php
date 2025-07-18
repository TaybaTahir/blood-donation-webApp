@extends('layouts.app')
@section('content')
    <div class="mt-16 mx-auto p-6 w-[95%] shadow-xs mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
        <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Requests</h2>
        <div class="overflow-x-auto">
            <table class="w-full overflow-x-auto">
                <thead class="bg-purple-600 text-white sticky top-0 z-10 whitespace-nowrap">
                <tr class="text-[12px] font-semibold tracking-wide text-left uppercase border-b bg-purple-600 text-white dark:border-gray-700 dark:text-gray-400 dark:bg-gray-800">
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">DOB</th>
                    <th class="px-4 py-3">Blood Group</th>
                    <th class="px-4 py-3">Needed Date</th>
                    <th class="px-4 py-3">Urgency</th>
                    <th class="px-4 py-3">Contact No.</th>
                    <th class="px-4 py-3">Reason</th>
                    <th class="px-4 py-3">Required Units</th>
                    <th class="px-4 py-3">City</th>
                    <th class="px-4 py-3">Hospital</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($requests as $request)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->name}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->dob}}</h2>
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
                                <h2>{{$request->contact_no}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->reason}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->required_units}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->location}}</h2>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <h2>{{$request->hospital}}</h2>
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
{{--                        <td class="px-4 py-3">--}}
{{--                            <div>--}}
{{--                                <form action="{{ route('$request.destroy', $request->id) }}" method="POST">--}}
{{--                                    @csrf--}}
{{--                                    @method('DELETE')--}}
{{--                                    <button--}}
{{--                                        type="submit"--}}
{{--                                        class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray"--}}
{{--                                        aria-label="Delete"--}}
{{--                                    >--}}
{{--                                        <svg--}}
{{--                                            class="w-5 h-5"--}}
{{--                                            aria-hidden="true"--}}
{{--                                            fill="currentColor"--}}
{{--                                            viewBox="0 0 20 20"--}}
{{--                                        >--}}
{{--                                            <path--}}
{{--                                                fill-rule="evenodd"--}}
{{--                                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"--}}
{{--                                                clip-rule="evenodd"--}}
{{--                                            ></path>--}}
{{--                                        </svg>--}}
{{--                                    </button>--}}
{{--                                </form>--}}
{{--                            </div>--}}
{{--                        </td>--}}
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end mt-4">
                {{ $requests->links('vendor.pagination.paginate') }}
            </div>
        </div>
    </div>
@endsection
