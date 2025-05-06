@extends('layouts.app')

@section('content')
    <div class="mt-16 mx-4 mb-2 p-6 w-[97%] overflow-hidden shadow-sm bg-white rounded-xl">
        <div class="w-full lg:w-1/2 px-4 sm:px-12">
            <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Find Donors</h2>
            <!-- Location (Map) -->
            <div class="w-full md:w-1/3">
                <label class="block mt-4 text-sm">
                    <span class="text-gray-700 dark:text-gray-400">Current Location</span>
                </label>
                <!-- Map Container -->
                <div id="map" style="height: 400px; width: 100%;"></div>
            </div>

            <form action="{{ route('recipients.findDonors') }}" method="GET"
                  class="flex flex-col md:flex-row md:items-end gap-6 justify-center">
                <div class="w-full md:w-4/12">
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Blood Group</span>
                        <select name="blood_group"
                                class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                required>
                            <option value="">Select Blood Group</option>
                            <option value="A+" {{request('blood_group') == 'A+' ? 'selected' : ''}}>A+</option>
                            <option value="A-" {{ request('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                            <option value="B+" {{ request('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                            <option value="B-" {{ request('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                            <option value="O+" {{ request('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                            <option value="O-" {{ request('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                            <option value="AB+" {{ request('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                            <option value="AB-" {{ request('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                        </select>
                    </label>
                </div>

                <!-- Location -->
                <div class="w-full md:w-1/3">
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">City</span>
                        @php
                            $cities = \App\Models\Location::all();
                        @endphp
                        <select name="location_id"
                                class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                required>
                            <option value="">Select City</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}" {{ old('location_id') == $city->id ? 'selected' : '' }} class="form-input block w-full mt-1 text-sm border-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" >
                                    {{ $city->city }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <!-- Search Button -->
                <div class="w-full md:w-auto">
                    <button type="submit"
                            class="w-full px-6 py-2 bg-purple-600 text-white text-sm rounded-lg hover:bg-purple-700">
                        Search
                    </button>
                </div>
            </form>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    if (navigator.geolocation) {
                        // Try to get the user's current location
                        navigator.geolocation.getCurrentPosition(function(position) {
                            const latitude = position.coords.latitude;
                            const longitude = position.coords.longitude;

                            // Initialize the map and set its view to the user's location
                            const map = L.map('map').setView([latitude, longitude], 13);  // Set zoom level to 13

                            // Add OpenStreetMap tile layer
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                            }).addTo(map);

                            // Add a marker at the user's location
                            L.marker([latitude, longitude]).addTo(map)
                                .bindPopup('You are here!')
                                .openPopup();
                        }, function(error) {
                            // If there's an error, show an alert
                            alert('Unable to retrieve your location. Please enable location services in your browser.');
                        });
                    } else {
                        alert("Geolocation is not supported by this browser.");
                    }
                });
            </script>

        </div>

        @if(request('blood_group') && request('location_id'))
            @if($donors->count() > 0)
                <div class="w-full mt-8 mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Matching Donors</h2>

                    <table class="w-full whitespace-no-wrap">
                        <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-white bg-purple-600 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Blood Group</th>
                            <th class="px-4 py-3">Address</th>
                            <th class="px-4 py-3">Actions</th>

                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        @foreach($donors as $donor)
                            <tr class="text-gray-700 dark:text-gray-400">
                                <td class="px-4 py-3">{{ $donor->name }}</td>
                                <td class="px-4 py-3">{{ $donor->blood_group }}</td>
                                <td class="px-4 py-3">{{ $donor->address }}</td>
                                <td class="px-4 py-3">
                                    <a href="/request" class="text-purple-600 hover:underline">Request Now</a>
                                </td>

                            </tr>
                        @endforeach
                    </table>
                </div>
            @else
                <!-- If no donors are found, display a message -->
                <div class="w-full mt-8 mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    <p class="text-lg text-gray-700 dark:text-gray-300">No matching donors found.</p>
                </div>
            @endif
        @endif
    </div>
@endsection
