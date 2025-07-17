@include('components.header')
<div class="flex h-screen bg-gray-50 dark:bg-gray-900" x-data="data()" :class="{ 'overflow-hidden': isSideMenuOpen }">
    @include('components.sidebar')
    <div x-show="isSideMenuOpen" class="fixed inset-0 z-10 flex items-end bg-black bg-opacity-50 sm:items-center sm:justify-center" @click="closeSideMenu" @keydown.escape="closeSideMenu" aria-hidden="true"></div>
    <aside class="fixed inset-y-0 z-20 w-64 overflow-y-auto bg-white dark:bg-gray-800 md:hidden" x-show="isSideMenuOpen" x-transition:enter="transition ease-in-out duration-150"
           x-transition:enter-start="transform -translate-x-full"
           x-transition:enter-end="transform translate-x-0"
           x-transition:leave="transition ease-in-out duration-150"
           x-transition:leave-start="transform translate-x-0"
           x-transition:leave-end="transform -translate-x-full"
           @click.away="closeSideMenu"
           @keydown.escape="closeSideMenu">
        @include('components.sidebar')
    </aside>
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
