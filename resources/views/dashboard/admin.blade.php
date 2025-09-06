<div class="mx-auto">
    <div class="flex justify-end">
        <a href=" {{ route('admin_notification') }}"
           class="text-white bg-purple-600 p-3 rounded-lg hover:bg-purple-700">
            Send Notification
        </a>
    </div>

    <div class="grid gap-4 mb-8 mt-16 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6">
        <!-- Card -->
        <div class="flex w-full items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
            <div
                class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-xm font-medium text-gray-600 dark:text-gray-400">Total Donors</p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $totalDonors }}</p>
            </div>
        </div>
        <!-- Card -->
        <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
            <div
                class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Male Donors</p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $maleDonors }}
                </p>
            </div>
        </div>
        <!-- Card -->
        <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
            <div
                class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Female Donors</p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $femaleDonors }}
                </p>
            </div>
        </div>
        <!-- Card -->
        <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
            <div
                class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Recipients</p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $totalRecipients }}
                </p>
            </div>
        </div>
        <!-- Card -->
        <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
            <div
                class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Male Recipients</p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $maleRecipients }}
                </p>
            </div>
        </div>
        <!-- Card -->
        <div class="w-full flex items-center p-4 bg-white rounded-lg shadow-xs hover:-translate-y-1 transition-all duration-300 dark:bg-gray-800">
            <div
                class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Female Recipients</p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $femaleRecipients }}
                </p>
            </div>
        </div>
    </div>
    <div class="grid gap-4 mb-8 mt-16 grid-cols-1 lg:grid-cols-2">
        <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Total Requests
            </h4>
            <canvas id="totalChart" class="w-full h-full"></canvas>
        </div>
        <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Pending Requests
            </h4>
            <canvas id="pendingChart" class="w-full h-full"></canvas>
        </div>
        <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Accepted Requests
            </h4>
            <canvas id="acceptedChart" class="w-full h-full"></canvas>
        </div>
        <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Rejected Requests
            </h4>
            <canvas id="rejectedChart" class="w-full h-full"></canvas>
        </div>
        <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Total Donations
            </h4>
            <canvas id="donationCounts" class="w-full h-full"></canvas>
        </div>
        <div class="w-full h-80 mb-10 p-8 bg-white rounded-lg shadow-xs">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Recipient Approval Requests
            </h4>
            <canvas id="regularApprovalChart" class="w-full" height="230vh"></canvas>
        </div>

    </div>


    <script>
        window.chartTotal = {!! json_encode($total) !!};
        window.chartPending = {!! json_encode($pending) !!};
        window.chartAccepted = {!! json_encode($accepted) !!};
        window.chartRejected = {!! json_encode($rejected) !!};
        window.chartDonations = {!! json_encode($totalDonations) !!};
        window.regularApprovalChartData = {!! json_encode($dailyRegularApprovals) !!}; // ✅
    </script>
</div>
