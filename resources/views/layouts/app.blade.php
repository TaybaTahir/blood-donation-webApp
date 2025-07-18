@include('components.header')
<div class="flex h-screen bg-gray-50 dark:bg-gray-900" x-data="data()" :class="{ 'overflow-hidden': isSideMenuOpen }">
    @include('components.sidebar')
    <div x-show="isSideMenuOpen" class="fixed inset-0 z-10 flex items-end bg-black bg-opacity-50 sm:items-center sm:justify-center" @click="closeSideMenu" @keydown.escape="closeSideMenu" aria-hidden="true"></div>
    <div class="flex flex-col flex-1 w-full">
        @include('components.navbar')
        <main class="h-full overflow-y-auto">
            <div class="px-6 mx-auto w-full max-w-7xl py-6">
                @yield('content')
            </div>
        </main>
    </div>
</div>
@include('components.footer')
