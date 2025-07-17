@extends('layouts.app')
@section('content')
@include('components.errorMsg')

    <div class="mt-16 mx-4 mb-2 p-6 w-[97%] overflow-hidden shadow-sm bg-white rounded-xl">
        <div class="w-full lg:w-1/2 px-4 sm:px-12">
            <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Find Donors</h2>
            <div id="map" style="width: 100%; height: 400px;" class="mb-6"></div>

            <form method="POST" action="{{ route('recipients.findDonors') }}" class="flex flex-col md:flex-row md:items-end gap-6 justify-center">
                @csrf
                <div class="w-full md:w-4/12">
                    <label class="block mt-4 text-sm">
                        <span class="text-lg text-gray-700 dark:text-gray-400">Blood Group</span>
                        <div class="relative">
                            <select name="blood_group"
                                    class="appearance-none relative block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input pr-8"
                                    required>
                                <option value="">Select Blood Group</option>
                                <option value="A+" {{ request('blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A-" {{ request('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ request('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ request('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="O+" {{ request('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ request('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                                <option value="AB+" {{ request('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ request('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.939l3.71-3.71a.75.75 0 011.08 1.04l-4.24 4.25a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </label>
                </div>
                <div class="w-full md:w-4/12">
                    <label class="block mt-4 text-sm">
                        <span class="text-lg text-gray-700 dark:text-gray-400">Radius (km)</span>
                        <input type="number"
                               name="radius"
                               min="1"
                               max="500"
                               value="{{ request('radius') ?? 20 }}"
                               placeholder="Enter search radius"
                               class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                               required>
                    </label>
                </div>


                <input type="hidden" name="latitude" id="latitude" value="{{ request('latitude') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ request('longitude') }}">

                <div class="md:w-30 sm:w-full">
                    <button type="submit"
                            class="w-full px-6 py-2 bg-purple-600 text-white text-sm rounded-lg hover:bg-purple-700">
                        Search
                    </button>
                </div>
            </form>

            <!-- Matching Donors Table -->
            @if(isset($donors))
                <form method="POST" action="{{ route('recipients.showRequestForm') }}">
                    @csrf
                    <div class="mt-8 mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    @if($donors->count()>0)

                        <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Matching Donors</h2>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left whitespace-no-wrap">
                                <thead>
                                <tr class="text-xs font-semibold tracking-wide text-white bg-purple-600 uppercase border-b dark:border-gray-700 dark:bg-gray-800">
                                    <th class="px-4 py-3"></th>
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">Blood Group</th>
                                    <th class="px-4 py-3">Contact no</th>
                                    <th class="px-4 py-3">Distance</th>
                                    <th class="px-4 py-3">Address</th>
                                    <th class="px-4 py-3">City</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                                @foreach($donors as $donor)
                                        <tr id="donor-row-{{ $donor->id }}" class="text-gray-700 dark:text-gray-400" >
                                        <td class="px-4 py-3">
                                            <input type="checkbox" name="selected_donors[]" value="{{ $donor->id }}" class="form-checkbox text-purple-600 border border-purple-600">
                                        </td>
                                        <td class="px-4 py-3">{{ $donor->name }}</td>
                                        <td class="px-4 py-3">{{ $donor->blood_group }}</td>
                                        <td class="px-4 py-3">{{ $donor->contact_no }}</td>
                                        <td class="px-4 py-3">{{ number_format($donor->distance ?? 0, 2) }} km</td>
                                        <td class="px-4 py-3">{{ $donor->address }}</td>
                                        <td class="px-4 py-3">{{ $donor->location->city }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-lg text-gray-700 dark:text-gray-300">No matching donors found.</p>
                    @endif
                        <div class="mt-4 text-right">
                            <button type="submit" class="px-6 py-2 bg-purple-600 text-white text-sm rounded-lg hover:bg-purple-700">
                                Request Selected Donors
                            </button>
                        </div>
                </div>
                </form>
            @endif
        </div>
    </div>
    {{--    ***********************************Map Using Google API**************************************--}}
    {{--    <script>--}}
    {{--            function initMap() {--}}
    {{--            var lat = parseFloat("{{ $latitude ?? '0' }}");--}}
    {{--            var lng = parseFloat("{{ $longitude ?? '0' }}");--}}

    {{--            if (!lat || !lng) {--}}
    {{--                if (navigator.geolocation) {--}}
    {{--                    navigator.geolocation.getCurrentPosition(function(position) {--}}
    {{--                        document.getElementById('latitude').value = position.coords.latitude;--}}
    {{--                        document.getElementById('longitude').value = position.coords.longitude;--}}
    {{--                        document.forms[0].submit();--}}
    {{--                    }, function() {--}}
    {{--                        alert("Location permission is required.");--}}
    {{--                    });--}}
    {{--                } else {--}}
    {{--                    alert("Geolocation not supported.");--}}
    {{--                }--}}
    {{--                return;--}}
    {{--            }--}}

    {{--            const map = new google.maps.Map(document.getElementById('map'), {--}}
    {{--                center: { lat: lat, lng: lng },--}}
    {{--                zoom: 13--}}
    {{--            });--}}

    {{--            const userMarker = new google.maps.Marker({--}}
    {{--                position: { lat: lat, lng: lng },--}}
    {{--                map: map,--}}
    {{--                title:"You are here",--}}
    {{--                icon: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"--}}
    {{--            });--}}

    {{--            @foreach($donors as $donor)--}}
    {{--            new google.maps.Marker({--}}
    {{--                position: { lat: {{ $donor->latitude }}, lng: {{ $donor->longitude }} },--}}
    {{--                map: map,--}}
    {{--                title: "{{ $donor->name }} {{ $donor->blood_group }}",--}}
    {{--            });--}}
    {{--            @endforeach--}}
    {{--        }--}}

    {{--    </script>--}}



    {{--    **********************************Map Using Leaflet.js+OpenStreetMap***********************************--}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const latInput = document.getElementById("latitude");
        const lngInput = document.getElementById("longitude");

        let initialLat = parseFloat(latInput.value || 0);
        let initialLng = parseFloat(lngInput.value || 0);

        function initializeMap(lat, lng) {
            const map = L.map('map').setView([lat, lng], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const marker = L.marker([lat, lng], { draggable: true}).addTo(map).bindPopup("You are here").openPopup();

            marker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                latInput.value = pos.lat;
                lngInput.value = pos.lng;
            });

            map.on('click', function (e) {
                const pos = e.latlng;
                marker.setLatLng(pos);
                latInput.value = pos.lat;
                lngInput.value = pos.lng;
            });

            @foreach($donors ?? [] as $donor)
            L.marker([{{ $donor->latitude }}, {{ $donor->longitude }}])
                .addTo(map)
                .bindPopup(`<strong>{{ $donor->name }}</strong><br>{{ $donor->blood_group }}`)
                .on('click', () => {
                    const donor = document.getElementById('donor-row-{{ $donor->id }}');
                    if (donor) {
                        donor.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        donor.classList.add('bg-purple-100');
                        setTimeout(() => donor.classList.remove('bg-purple-100'), 2000);
                    }
                });
            @endforeach

        }

        if (!initialLat || !initialLng) {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function (position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        latInput.value = lat;
                        lngInput.value = lng;
                        initializeMap(lat, lng);
                    },
                    function () {
                        alert("Location permission denied. Choose manually.");
                    }
                );
            } else {
                alert("Geolocation not supported.");
            }
        } else {
            initializeMap(initialLat, initialLng);
        }
    });
</script>

@endsection
