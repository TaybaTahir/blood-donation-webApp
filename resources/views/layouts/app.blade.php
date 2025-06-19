@include('components.header')
@if(session('error'))
    @include('components.errorMsg')
@endif
    <div class="flex h-screen bg-white">
    <div class="md:w-[15%]">
        @include('components.sidebar')
    </div>
    <div class="flex flex-col flex-1 md:w-[85%] bg-gray-50">
        <div>
            @include('components.navbar')
        </div>
        <main class="flex-1 overflow-auto p-4 mx-1">
            @yield('content')
        </main>
    </div>
</div>

@include('components.footer')
