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
    <div class="block text-sm">
        <ul class="text-xs text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
