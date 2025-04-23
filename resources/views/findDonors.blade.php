@extends('layouts.app')
@section('content')
    <div class=" mt-16 mx-4 mb-2 p-6 w-[97%] overflow-hidden shadow-sm bg-white rounded-xl">
        <div class="w-full lg:w-1/2 px-4 sm:px-12">
            <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Find Donor</h2>
            <form action="" method="GET" class="flex flex-col md:flex-row md:items-end gap-6 justify-center">
                <!-- Blood Group -->
                <div class="w-full md:w-4/12">
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Blood Group</span>
                        <select name="blood_group" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                required>
                            <option value="A+">Select Blood Group</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                        </select>
                    </label>
                </div>

                <!-- Location -->
                <div class="w-full md:w-1/3">
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">City</span>                    @php
                        $cities = ['Abbottabad', 'Ahmadpur East', 'Attock', 'Bahawalnagar', 'Bahawalpur', 'Bannu', 'Battagram', 'Bhakkar',
        'Bhalwal', 'Burewala', 'Chakwal', 'Chaman', 'Charsadda', 'Chiniot', 'Dadu', 'Daska', 'Dera Ghazi Khan',
        'Dera Ismail Khan', 'Faisalabad', 'Gojra', 'Gujranwala', 'Gujrat', 'Gwadar', 'Hafizabad', 'Hangu',
        'Haripur', 'Hyderabad', 'Islamabad', 'Jacobabad', 'Jaranwala', 'Jhang', 'Jhelum', 'Kamoke', 'Karachi',
        'Kasur', 'Khanewal', 'Khanpur', 'Khairpur', 'Khushab', 'Kohat', 'Kotli', 'Lahore', 'Larkana', 'Layyah',
        'Lodhran', 'Mandi Bahauddin', 'Mansehra', 'Mardan', 'Mingora', 'Mirpur', 'Mirpur Khas', 'Multan',
        'Muzaffargarh', 'Muzaffarabad', 'Nawabshah', 'Nowshera', 'Okara', 'Pakpattan', 'Peshawar', 'Quetta',
        'Rahim Yar Khan', 'Rawalpindi', 'Sadiqabad', 'Sahiwal', 'Sargodha', 'Sheikhupura', 'Shikarpur',
        'Sialkot', 'Sukkur', 'Swabi', 'Swat', 'Tando Adam', 'Tando Allahyar', 'Toba Tek Singh', 'Vehari',
        'Wah Cantt', 'Zhob', 'Ziarat'];
                    @endphp
                    <select name="location" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            required>
                        <option value="">Select</option>
                        @foreach($cities as $city)
                            <option
                                value="{{ $city }}" {{ request('location') == $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                    </label>
                </div>

                <!-- Search Button -->
                <div class="w-full md:w-auto">
                    <button type="submit"
                            class="w-full  px-6 py-2 bg-purple-600 text-white text-sm rounded-lg hover:bg-purple-700">
                        Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Donor List -->
            <div class="w-full mt-8 mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Matching Donors</h2>

                <table class="w-full whitespace-no-wrap ">
                    <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left  text-white bg-purple-600  uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                    >
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Blood Group</th>
                        <th class="px-4 py-3">Address</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                    </thead>
                        <tbody
                            class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800"
                        >
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <h2>Tayba</h2>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <h2>A+</h2>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <h2>Gujranwala</h2>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <a href="/request" class="text-purple-600 hover:underline">Request Now</a>
                            </td>
                        </tr>

                        </tbody>
                </table>
            </div>
</div>

@endsection
