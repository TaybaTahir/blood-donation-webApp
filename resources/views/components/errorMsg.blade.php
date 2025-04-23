@if(!empty(session('success')))
    <label class="block text-sm">
        <span class="text-xs text-purple-600 dark:text-red-400" role="alert">
            {{session('success')}}
        </span>
    </label>
@endif
@if(!empty(session('error')))
    <label class="block text-sm">
        <span class="text-xs text-purple-600 dark:text-red-400" role="alert">
            {{session('error')}}
        </span>
    </label>
@endif
