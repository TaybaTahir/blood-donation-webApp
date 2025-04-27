@extends('layouts.app')

@section('content')
    <div class="mt-14 mx-8 p-6 w-[95%] shadow-sm bg-white overflow-hidden rounded-xl">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-semibold text-purple-600 dark:text-white">Frequently Asked Questions</h2>
            @can('donate blood')
                <a href="/donate"
                   class="inline-block px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg shadow-md transition duration-300 ease-in-out md:block">
                    Donate Now
                </a>
            @endcan
        </div>

        @foreach ($faqs as $faq)
            <div class="mt-4">
                <div class="w-full p-4 bg-gray-100 rounded-lg dark:bg-gray-800 focus-within:ring-2 focus-within:ring-purple-300 focus-within:ring-offset-2 focus-within:ring-offset-white dark:focus-within:ring-offset-gray-800">
                    <details class="group">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold text-gray-600 dark:text-gray-200">
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('/assets/img/f.png') }}" class="w-12 h-8 object-contain" alt="Icon">
                                <span>{{ $faq->question }}</span>
                            </div>
                            <span class="transition group-open:rotate-180">
                                <svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                     stroke-width="1.5" viewBox="0 0 24 24" width="24">
                                    <path d="M6 9l6 6 6-6"></path>
                                </svg>
                            </span>
                        </summary>
                        <p class="group-open:animate-fadeIn mt-3 text-sm text-gray-600 dark:text-gray-300">
                            {{ $faq->answer }}
                        </p>
                    </details>
                </div>
            </div>
        @endforeach
    </div>
@endsection
