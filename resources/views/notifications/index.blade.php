@extends('layouts.app')

@section('content')
    <div class="mt-16 mx-8 p-6 w-[95%] shadow-xs mb-12 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
    <h2 class="text-xl font-semibold text-purple-600 dark:text-white mb-4">Notifications</h2>

    @if(session('success'))
        <div class="mb-4 text-green-600 font-medium">{{ session('success') }}</div>
    @endif

    @if($unread->count())
        <form action="{{ route('notifications.markAllAsRead') }}" method="POST" class="mb-4">
            @csrf
           <div class="flex justify-end">
             <button type="submit" class="bg-purple-600 text-white px-3 py-1 rounded hover:bg-green-700 text-sm">
                Mark All as Read
            </button>
           </div>
        </form>
    @endif
    

    {{-- Unread --}}
    @if($unread->count())
        <h3 class="text-lg font-semibold text-purple-600 mb-2">Unread</h3>
        <ul class="list-none p-0 m-0">
            @foreach($unread as $notification)
                @include('notifications._notification', ['notification' => $notification, 'unread' => true])
            @endforeach
        </ul>
    @endif

    {{-- Read --}}
    @if($read->count())
        <h3 class="text-lg font-semibold text-purple-600 mt-6 mb-2">Read</h3>
        <ul class="list-none p-0 m-0">
            @foreach($read as $notification)
                @include('notifications._notification', ['notification' => $notification, 'unread' => false])
            @endforeach
        </ul>
    @endif

    @if($unread->isEmpty() && $read->isEmpty())
        <p class="text-gray-500">No notifications available.</p>
    @endif
</div>

@endsection
