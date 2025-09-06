@extends('layouts.app')

@section('content')
    <div class="mt-16 mx-auto p-6 w-[95%] shadow-sm bg-white overflow-hidden rounded-xl">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-semibold text-purple-600 dark:text-white">Broadcast Message</h2>
        </div>
        <form action="{{ route('admin.send.notification') }}" method="POST">
            @csrf
            <div class="flex flex-row items-center space-x-4 mb-4">
                <label class="text-lg font-semibold whitespace-nowrap">Send To:</label>
                <div class="relative">
                <select id="target-select" name="target" required
                        class="form-input appearance-none text-sm border-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">
                    <option value="">Select User</option>
                    <option value="all">All Users</option>
                    <option value="donors">Donors</option>
                    <option value="recipients">Recipients</option>
                    <option value="specific">Specific User</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.939l3.71-3.71a.75.75 0 011.08 1.04l-4.24 4.25a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </div>
                </div>

                <div id="specific-user-field" class="hidden relative">
                    <button type="button" id="dropdown-button"
                            class="ml-2 w-64 border border-gray-300 rounded px-3 py-2 text-left flex justify-between items-center focus:outline-none focus:border-purple-400">
                        Select Users
                        <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.939l3.71-3.71a.75.75 0 011.08 1.04l-4.24 4.25a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </button>
                    <div id="dropdown-panel"
                         class="absolute mt-1 w-full bg-white border border-gray-300 rounded shadow-lg hidden z-10 max-h-60 overflow-y-auto">
                        @foreach($users as $user)
                            <label class="flex items-center px-3 py-2 hover:bg-purple-50 cursor-pointer">
                                <input type="checkbox" name="user_ids[]" value="{{ $user->id }}"
                                       class="form-checkbox text-purple-600 border border-purple-600 mr-2">
                                <span class="text-sm">{{ $user->name }} ({{ $user->email }})</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex flex-row mb-4">
                <label for="message" class="text-lg font-semibold mx-2 whitespace-nowrap">Message:</label>
                <textarea id="message" name="message" class="border rounded p-2 w-full h-50" required></textarea>
            </div>


            <div class="flex justify-end space-x-4 mt-4">
                <button type="submit"
                        class="text-white bg-purple-600 p-3 rounded-lg hover:bg-purple-700">
                    Send
                </button>
                <a href="{{ route('home') }}"
                   class="text-white bg-purple-600 p-3 rounded-lg hover:bg-purple-700">
                    Cancel
                </a>
            </div>

        </form>
    </div>
    <script>
        const targetSelect = document.getElementById('target-select');
        const specificField = document.getElementById('specific-user-field');
        const dropdownButton = document.getElementById('dropdown-button');
        const dropdownPanel = document.getElementById('dropdown-panel');

        // Show/hide the specific user field based on selection
        targetSelect.addEventListener('change', function() {
            if (this.value === 'specific') {
                specificField.classList.remove('hidden');
            } else {
                specificField.classList.add('hidden');
                dropdownPanel.classList.add('hidden'); // Hide panel when switching
            }
        });

        // Toggle dropdown panel
        dropdownButton.addEventListener('click', function() {
            dropdownPanel.classList.toggle('hidden');
        });

        // Close dropdown if clicked outside
        document.addEventListener('click', function(e) {
            if (!specificField.contains(e.target)) {
                dropdownPanel.classList.add('hidden');
            }
        });
    </script>

@endsection
