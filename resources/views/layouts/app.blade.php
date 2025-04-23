@include('components.header')
<div class="flex h-screen bg-white dark:bg-gray-900 ">
    @include('components.sidebar')
    <div class="flex flex-col flex-1 w-full bg-gray-50">
        @include('components.navbar')
        <main>
            @yield('content')
        </main>
    </div>
</div>
@include('components.footer')
