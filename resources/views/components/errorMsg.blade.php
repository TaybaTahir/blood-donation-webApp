@if(!empty(session('success')))
    <div class="m-2 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>

@endif

@if(!empty(session('error')))
    <div class="m-2 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-3" role="alert">
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="m-2 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
        <ul class="text-xs text-red-600 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

