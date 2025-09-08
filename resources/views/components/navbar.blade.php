<div class="md:pl-64 flex flex-col flex-1 w-full">
    <nav class="z-10 py-4 bg-white shadow-md dark:bg-gray-800">
        <div class="container flex items-center justify-between h-full px-6 mx-auto text-purple-600 dark:text-purple-300">
            <button
                class="p-1 mr-5 -ml-1 rounded-md md:hidden focus:outline-none focus:shadow-outline-purple"
                @click="toggleSideMenu"
                aria-label="Menu"
            >
                <svg
                    class="w-6 h-6"
                    aria-hidden="true"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                >
                    <path
                        fill-rule="evenodd"
                        d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                        clip-rule="evenodd"
                    ></path>
                </svg>
            </button>
            <div class="flex-1 text-center lg:text-left lg:ml-0">
                @if(Auth::user()->role == '0')
                    <h1 class="text-lg font-semibold">Hello! Admin</h1>
                @endif
            </div>
            <ul class="flex items-center space-x-6">
                <li>
                    <a href="{{ route('notifications.index') }}" class="relative">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                        </svg>
                        @php $uc = auth()->user()->unreadNotifications->count(); @endphp
                        @if($uc)
                            <span class="absolute top-0 right-0 flex items-center justify-center w-3 h-3 text-xs font-bold text-white bg-red-600 rounded-full">{{ $uc }}</span>
                        @endif
                    </a>
                </li>
                <li class="relative">
                    <button @click="isProfileMenuOpen = !isProfileMenuOpen" class="focus:outline-none">
                        <img class="object-cover w-8 h-8 rounded-full" src="{{ asset(Auth::user()->profile_pic) }}" alt="Profile"/>
                    </button>
                    <div
                        x-show="isProfileMenuOpen"
                        x-transition.origin.top.right
                        @click.away="isProfileMenuOpen = false"
                        class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border rounded-md shadow-lg z-30"
                    >
{{--                        switch role--}}
                        @if(Auth::user()->role != 0)
                            <form method="POST" action="{{ route('role.switch') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                    @if(Auth::user()->role == 1)
                                        Switch to Recipient
                                    @elseif(Auth::user()->role == 2)
                                        Switch to Donor
                                    @endif
                                </button>
                            </form>
                        @endif

                        <a href="/profile" class="block px-4 py-2 text-purple-600 hover:bg-gray-100">Profile</a>



                        <form method="POST" action="/logout" id="logout-form">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-purple-600 hover:bg-gray-100" onclick="return confirmLogout(event)">
                                Log out
                            </button>
                        </form>
                    </div>
                </li>
                @if(Auth::user()->role == '1')
                    <li>
              <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $eligible ? 'bg-green-200 text-green-600' : 'bg-red-200 text-red-600' }}">
                {{ $status }}
              </span>
                    </li>
                @endif
            </ul>
        </div>
    </nav>

