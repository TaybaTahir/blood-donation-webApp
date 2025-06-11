@include('components.header')

<div class="min-h-screen bg-gray-100 flex items-center justify-center">
    <div class="flex flex-col md:flex-row w-full m-4 max-w-6xl border border-black shadow-lg rounded-2xl overflow-hidden">

        <!-- Image section -->
        <div class="w-full md:w-4/12">
            <img src="{{ asset('./assets/img/blood.jpg') }}" class="h-full w-full object-cover" alt="Blood Donation">
        </div>

        <!-- Form section -->
        <div class="w-full md:w-8/12">
            <div class="bg-white p-6 w-full h-full">
                <h1 class="mb-4 text-2xl font-semibold text-purple-600">Register Now</h1>
                <form action="/register" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-sm relative">
                                <span class="text-gray-700">Register as</span>

                                <div class="relative">
                                    <select name="role" id="roleSelect" required
                                            class="form-input appearance-none block w-full mt-1 text-sm border-gray-300 pr-10 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">
                                        <option value="" disabled selected>Select Role</option>
                                        <option value="1">Donor</option>
                                        <option value="2">Recipient</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.939l3.71-3.71a.75.75 0 011.08 1.04l-4.24 4.25a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                            </label>

                        </div>

                        <div>
                            <label class="block text-sm">
                                <span class="text-gray-700">Name</span>
                                <input type="text" name="name" required value="{{ old('name') }}"
                                       placeholder="John Doe"
                                       class="form-input bg-pink-500 block w-full mt-1 text-sm focus:border-purple-400 focus:outline-none focus:shadow-outline-purple"/>
                            </label>
                        </div>
                        <div>
                            <label class="block text-sm">
                                <span class="text-gray-700">DOB</span>
                                <input type="date" name="dob" required
                                       class="form-input block w-full mt-1 text-sm border-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple"/>
                            </label>
                        </div>
                        <div class="w-full md:w-1/3">
                            <label class="block text-sm">
                                <span class="text-gray-700 dark:text-gray-400">City</span>
                                @php
                                    $cities = \App\Models\Location::all();
                                @endphp
                                <div class="relative">
                                    <select name="location_id"
                                            class="block w-full mt-1 text-sm appearance-none dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input pr-10"
                                            required>
                                        <option value="">Select City</option>
                                        @foreach($cities as $city)
                                            <option value="{{ $city->id }}" {{ old('location_id') == $city->id ? 'selected' : '' }}>
                                                {{ $city->city }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.939l3.71-3.71a.75.75 0 011.08 1.04l-4.24 4.25a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                        <div>
                            <label class="block text-sm">
                                <span class="text-gray-700">Profile Picture</span>
                                <input type="file" name="profile_pic" accept="image/*"
                                       class="block w-full text-sm text-black file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-black file:text-white hover:file:bg-gray-800 mt-1 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-400">
                            </label>
                        </div>

                        <div class="col-span-2">
                            <label class="text-sm">
                                <span class="text-gray-700">Email</span>
                                <input type="email" name="email" required value="{{ old('email') }}"
                                       placeholder="example@mail.com"
                                       class="form-input block w-full mt-1 text-sm border-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple"/>
                                <span class="text-xs text-red-600">{{ $errors->first('email') }}</span>
                            </label>
                        </div>
                        <div>
                            <label class="block text-sm">
                                <span class="text-gray-700">Password</span>
                                <input type="password" name="password" required
                                       placeholder="********"
                                       class="form-input block w-full mt-1 text-sm border-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple"/>
                                <span class="text-xs text-red-600">{{ $errors->first('password') }}</span>
                            </label>
                        </div>
                        <div>
                            <label class="block text-sm">
                                <span class="text-gray-700">Contact No.</span>
                                <input type="text" name="contact_no" required
                                       placeholder="03000000000"
                                       class="form-input block w-full mt-1 text-sm border-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple"/>
                            </label>
                        </div>
                        <div>
                            <label class="text-sm relative">
                                <span class="text-gray-700">Blood Group</span>

                                <div class="relative">
                                    <select name="blood_group" required
                                            class="form-input appearance-none block w-full mt-1 text-sm border-gray-300 pr-10 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">
                                        <option value="" disabled selected>Select Blood Group</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.939l3.71-3.71a.75.75 0 011.08 1.04l-4.24 4.25a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <div>
                            <label class="block text-sm relative">
                                <span class="text-gray-700">Gender</span>
                                <div class="relative">
                                    <select name="gender" required
                                            class="form-input appearance-none block w-full mt-1 text-sm border-gray-300 pr-10 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">
                                        <option value="" disabled selected>Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.939l3.71-3.71a.75.75 0 011.08 1.04l-4.24 4.25a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                            </label>

                        </div>
                    </div>
                    <div id="donorFields" class="hidden mt-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm">
                                    <span class="text-gray-700">Weight (kg)</span>
                                    <input type="number" name="weight" min="45"
                                           placeholder="40"
                                           class="form-input block w-full mt-1 text-sm border-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple"/>
                                </label>
                            </div>
                            <div>
                                <label class="block text-sm">
                                    <span class="text-gray-700">Last Donation Date</span>
                                    <input type="date" name="last_donation_date"
                                           class="form-input block w-full mt-1 text-sm border-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple"/>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm">
                            <span class="text-gray-700">Address</span>
                            <input type="text" name="address" required value="{{ old('address') }}"
                                   placeholder="123 Street, City"
                                   class="form-input block w-full mt-1 text-sm border-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple"/>
                        </label>
                    </div>
                    <div id="recipientFields" class="hidden md:col-span-2 mt-4">
                        <label class="block text-sm">
                            <span class="text-gray-700">Reason for Requesting Blood</span>
                            <textarea name="reason" type="text" rows="1" placeholder="Explain your medical need or situation"
                                      class="form-input block w-full mt-1 text-sm border-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple"></textarea>
                        </label>
                    </div>
                    <div class="flex justify-between items-center mt-4">
                        <p class="text-sm">
                            <a href="/login" class="font-medium text-purple-600 hover:underline">Already have an account? Login</a>
                        </p>
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700">
                            Register
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('roleSelect');
        const donorFields = document.getElementById('donorFields');
        const recipientFields = document.getElementById('recipientFields');

        const weightInput = document.querySelector('input[name="weight"]');
        const reasonTextarea = document.querySelector('textarea[name="reason"]');

        function toggleFields() {
            const role = roleSelect.value;

            if (role === "1") {
                donorFields.classList.remove('hidden');
                recipientFields.classList.add('hidden');

                weightInput.setAttribute('required', 'required');
                reasonTextarea.removeAttribute('required');
            } else if (role === "2") {
                recipientFields.classList.remove('hidden');
                donorFields.classList.add('hidden');

                reasonTextarea.setAttribute('required', 'required');
                weightInput.removeAttribute('required');
            } else {
                donorFields.classList.add('hidden');
                recipientFields.classList.add('hidden');

                reasonTextarea.removeAttribute('required');
                weightInput.removeAttribute('required');
            }
        }

        toggleFields();
        roleSelect.addEventListener('change', toggleFields);
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Check if the browser supports geolocation
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                // Set the hidden fields with the coordinates
                document.getElementById('latitude').value = latitude;
                document.getElementById('longitude').value = longitude;
            }, function(error) {
                console.log("Error fetching location: ", error);
            });
        } else {
            console.log("Geolocation is not supported by this browser.");
        }
    });
</script>

@include('components.footer')
