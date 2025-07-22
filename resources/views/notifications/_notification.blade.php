@php
    $type = $notification->data['type'] ?? null;
@endphp

<li class="{{ $unread ? 'bg-purple-50' : 'bg-white dark:bg-gray-800' }} p-4 rounded shadow mb-3">
    @if ($type === 'donor_request')
        <div>
            <strong class="text-purple-700">Urgent need for {{ $notification->data['blood_group'] ?? 'Unknown' }} blood</strong><br>
            <small>{{ $notification->data['urgency'] ?? 'Normal' }} <span class="text-red-600">urgency</span></small><br>
            <small> Hospital Name: {{ $notification->data['hospital'] ?? 'Null' }}</small><br>
            <small>Requested by {{ $notification->data['recipient_name'] ?? 'Unknown' }} – Needed by {{ \Carbon\Carbon::parse($notification->data['needed_by'] ?? now())->format('M d, Y') }}</small>
            @if ($unread)
                <div class="mt-2 flex space-x-2">
                    <form action="{{ route('notification.accept', $notification->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs text-white bg-purple-600 px-2 py-1 rounded hover:bg-green-700">Accept</button>
                    </form>

                    <form action="{{ route('notification.reject', $notification->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs text-white bg-purple-600 px-2 py-1 rounded hover:bg-red-700">Reject</button>
                    </form>
                </div>
            @endif
        </div>
    @elseif ($type === 'recipient_update')
        <div>
            <strong class="text-purple-700 text-lg">Request Response</strong><br>
            <p><strong>Message:</strong> {{ $notification->data['message'] ?? 'No message available' }}</p>
            <small><strong>Date:</strong> {{ $notification->created_at->format('M d, Y h:i A') }}</small>

            @if ($unread)
                <form method="POST" action="{{ route('notifications.markAsRead', $notification->id) }}" class="mt-2">@csrf
                    <button type="submit" class="text-xs text-white bg-purple-600 px-2 py-1 rounded hover:bg-red-700">Mark as Read</button>
                </form>
            @endif
        </div>
    @elseif ($type === 'donation_made')
        <div>
            <strong class="text-purple-700">Blood donated</strong><br>
            <small>A <strong>{{ $notification->data['name'] ?? 'Unknown' }}</strong> has donated blood group <strong>{{ $notification->data['blood_group'] ?? 'Unknown' }}</strong></small><br>
            <small>{{ $notification->created_at->diffForHumans() }}</small>

            @if ($unread)
                <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST" class="mt-1">@csrf
                    <button type="submit" class="text-xs text-white bg-purple-600 px-2 py-1 rounded hover:bg-red-700">Mark as Read</button>
                </form>
            @endif
        </div>
    @elseif ($type === 'donation_received')
        <div>
            <strong class="text-purple-700">Blood Received</strong><br>
            <small>A <strong>{{ $notification->data['name'] ?? 'Unknown' }}</strong> has received blood group <strong>{{ $notification->data['blood_group'] ?? 'Unknown' }}</strong></small><br>
            <small>{{ $notification->created_at->diffForHumans() }}</small>

            @if ($unread)
                <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST" class="mt-1">@csrf
                    <button type="submit" class="text-xs text-white bg-purple-600 px-2 py-1 rounded hover:bg-red-700">Mark as Read</button>
                </form>
            @endif
        </div>
    @elseif($type === 'no_donors_found')
        <div>
            <strong class="text-red-700">No Donors Found</strong>
            <p>{{ $notification->data['message'] ?? 'No details available' }}</p>
            <small>{{ $notification->created_at->format('M d, Y h:i A') }}</small>
            @if ($unread)
                <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST" class="mt-1">@csrf
                    <button type="submit" class="text-xs text-white bg-purple-600 px-2 py-1 rounded hover:bg-red-700">Mark as Read</button>
                </form>
            @endif
        </div>
        @else
        <div>
            <p>{{ $notification->data['message'] ?? 'No details available' }}</p>
            <small>{{ $notification->created_at->format('M d, Y h:i A') }}</small>
        </div>
    @endif
</li>
