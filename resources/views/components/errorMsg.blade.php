@if(!empty(session('success')))
    <label class="block text-sm">
        <span class="text-xs text-green-600" role="alert">
            {{ session('success') }}
        </span>
    </label>
@endif

@if(!empty(session('error')))
    <label class="block text-sm">
        <span class="text-xs text-red-600" role="alert">
            {{ session('error') }}
        </span>
    </label>
@endif

@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
