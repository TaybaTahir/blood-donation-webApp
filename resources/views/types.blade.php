@extends('layouts.app')
@section('content')
    <div x-data="{ isModalOpen: false, bloodType: '', info: [] }" class="bg-gray-100 min-h-screen py-10">
        <div class="mx-8 mt-8 mb-5 px-6 bg-white shadow-sm p-6 rounded-xl">
            <h2 class="text-2xl font-semibold text-purple-600 dark:text-white mb-8">Blood Types</h2>
            <!-- Blood Type Grid -->
            <div class="grid gap-6 mb-2 mr-2 mb-8 md:grid-cols-2 xl:grid-cols-4">
                <!-- Example Card -->
                <template x-for="(item, index) in [
                { type: 'A+', img: 'a.png', info: [
                    'Second most common blood type (after O+)',
                    'Found in about 30-35% of the global population',
                    'Can receive blood from A+, A-, O+, and O-',
                    'Can donate blood to A+ and AB+'
                ]},
                { type: 'B+', img: 'b.png', info: [
                    'Third most common blood type globally',
                    'Can receive blood from B+, B-, O+, and O-',
                    'Can donate blood to B+ and AB+'
                ]},
                { type: 'O+', img: 'o.png', info: [
                    'Most common blood type worldwide',
                    'Can receive blood from O+ and O-',
                    'Can donate blood to all positive blood types (A+, B+, AB+, O+)'
                ]},
                { type: 'AB+', img: 'ab.png', info: [
                    'Known as the universal plasma donor',
                    'Can receive blood from all blood types',
                    'Can donate blood to AB+ only'
                ]},
                { type: 'A-', img: 'a-.png', info: [
                    'Rare blood type',
                    'Can receive blood from A- and O-',
                    'Can donate blood to A-, A+, AB-, AB+'
                ]},
                { type: 'B-', img: 'b-.png', info: [
                    'Rare blood type',
                    'Can receive blood from B- and O-',
                    'Can donate blood to B-, B+, AB-, AB+'
                ]},
                { type: 'O-', img: 'o-.png', info: [
                    'Universal blood donor',
                    'Can donate to all blood types',
                    'Can receive blood from O- only'
                ]},
                { type: 'AB-', img: 'ab-.png', info: [
                    'Rarest blood type (less than 1% of population)',
                    'Can receive from AB-, A-, B-, and O-',
                    'Can donate to AB- and AB+'
                ]}
            ]" :key="index">
                    <div
                        @click="isModalOpen = true; bloodType = item.type; info = item.info"
                        class="cursor-pointer rounded-xl shadow-md bg-gray-100 dark:bg-gray-800 hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 hover:ring-2 hover:ring-purple-400 p-5 flex flex-col items-center justify-center text-center"
                    >
                        <img :src="'{{ asset('assets/img') }}/' + item.img" :alt="item.type"
                             class="h-34 w-28 object-contain mb-4">
                    </div>
                </template>
            </div>

            <!-- Modal -->
            <div
                x-show="isModalOpen"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-50"
            >
                <div
                    x-show="isModalOpen"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-90"
                    @click.away="isModalOpen = false"
                    @keydown.escape.window="isModalOpen = false"
                    class="bg-white dark:bg-gray-900 w-full max-w-lg mx-4 sm:mx-auto p-6 rounded-lg shadow-lg"
                >
                    <div class="flex justify-between items-center border-b pb-2 mb-4">
                        <h3 class="text-xl font-semibold text-purple-700 dark:text-purple-300" x-text="bloodType"></h3>
                        <button @click="isModalOpen = false" class="text-gray-400 hover:text-purple-600">
                            ✖
                        </button>
                    </div>

                    <ul class="list-disc list-inside space-y-2 text-gray-700 dark:text-gray-200 text-sm">
                        <template x-for="point in info" :key="point">
                            <li x-text="point"></li>
                        </template>
                    </ul>
                </div>
            </div>
            <div class="mt-6 text-center text-lg font-medium text-red-600">
                <span class="italic">"One pint of blood can save up to three lives.</span> <br>
                <span
                    class="font-semibold text-purple-700">A small act for you, a life-saving miracle for someone else.</span>
                <br>
                <span class="text-gray-700">Be someone's hero — donate blood today."
                    @can('donate blood')
                        <a href="/donate"
                           class="inline-block mt-4 px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg shadow-md transition duration-300 ease-in-out">Donate Now
                        </a>
                    @endcan
                </span>
            </div>
        </div>
    </div>
@endsection
