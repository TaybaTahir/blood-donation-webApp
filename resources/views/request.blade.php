@extends('layouts.app')
@section('content')

    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full overflow-hidden">

            <!-- Form Container -->
            <div class="bg-white shadow-sm rounded-xl p-8 sm:p-12">

                <!-- Title -->
                <h1 class="text-2xl font-semibold text-purple-600 dark:text-blue-700 mb-4">Request Now</h1>

                <!-- Form Start -->
                <form action="/request-blood" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">

                        <!-- Left Column -->

                        <!-- Recipient's Name -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Recipient's Name</label>
                            <input type="text" name="name" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                   placeholder="John Doe" required value="{{old('name')}}"/>
                            <span class="text-xs text-red-600 dark:text-red-400">{{$errors->first('name')}}</span>
                        </div>

                        <!-- Recipient's Contact Number -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Contact Number</label>
                            <input type="text" name="contact_no" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                                   placeholder="03000000000" required value="{{old('contact_no')}}"/>
                            <span class="text-xs text-red-600 dark:text-red-400">{{$errors->first('contact_no')}}</span>
                        </div>

                        <!-- Blood Group -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Blood Group Needed</label>
                            <select name="blood_group" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" required>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>

                        <!-- Date Blood is Needed -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Needed By Date</label>
                            <input type="date" name="needed_by" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" required value="{{old('needed_by')}}"/>
                            <span class="text-xs text-red-600 dark:text-red-400">{{$errors->first('needed_by')}}</span>
                        </div>

                        <!-- Urgency Level -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Urgency Level</label>
                            <select name="urgency" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" required>
                                <option value="Low">Low</option>
                                <option value="Medium">Medium</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                        <div class="w-full md:w-1/3 mb-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">City</label>
                            @php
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
                        </div>

                        <!-- Reason for Blood Request -->
                        <div class="mb-3 col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Reason for Blood Request</label>
                            <textarea name="reason" rows="4" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="Explain the reason for your blood request..." required>{{old('reason')}}</textarea>
                            <span class="text-xs text-red-600 dark:text-red-400">{{$errors->first('reason')}}</span>
                        </div>

                        <!-- Request Confirmation Checkbox -->
                        <div class="mb-3 col-span-2">
                            <input type="checkbox" name="confirmation" class="mr-2 text-purple-600" required />
                            <label class="text-sm text-gray-700 dark:text-gray-400">
                                I confirm that I understand the requirements and urgency of the blood request.
                            </label>
                            <span class="text-xs text-red-600 dark:text-red-400">{{$errors->first('confirmation')}}</span>
                        </div>

                    </div> <!-- End of grid -->

                    <!-- Submit Button -->
                    <div class="flex justify-end mt-6">
                        <button type="submit" class="w-20 mr-6 md:w-auto px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400">
                            Submit
                        </button>
                        <a href="/findDonors" type="reset" class="w-20 md:w-auto px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-400">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

@endsection
