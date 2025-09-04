@php
    $acceptUrl = url("/donation/respond/{$request->id}/{$notifiable->id}?response=accept");
    $rejectUrl = url("/donation/respond/{$request->id}/{$notifiable->id}?response=reject");
@endphp

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Urgent Blood Request</title>
</head>
<body style="background-color: #f7fafc; padding: 20px; font-family: Arial, sans-serif;">

<div style="max-width: 600px; margin: auto; background-color: skyblue; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);">

    <h2 style="color: #2d3748; font-size: 22px; margin-bottom: 16px;">Urgent Blood Donation Request</h2>

    <p style="font-size: 16px; color: #4a5568;">
        Hello <strong>{{ $notifiable->name }}</strong>,
    </p>

    <p style="font-size: 16px; color: #4a5568; line-height: 1.6;">
        <strong>{{ $request->name }}</strong> near your location urgently needs your help. Below are the details:
    </p>

    <ul style="padding-left: 0; list-style: none; font-size: 15px; color: #4a5568; line-height: 1.6;">
        <li><strong>Blood Group:</strong> {{ $request->blood_group }}</li>
        <li><strong>Hospital Address:</strong> {{ $request->hospital }}</li>
        <li><strong>Urgency:</strong> {{ $request->urgency }}</li>
        <li><strong>Contact No:</strong> {{ $request->contact_no }}</li>
        <li><strong>Needed By:</strong> {{ \Carbon\Carbon::parse($request->needed_by)->format('M d, Y h:i A') }}</li>
        <li><strong>Reason:</strong> {{ $request->reason }}</li>
        <li><strong>Confirmation:</strong> {{ !empty($notification->data['confirmation']) && $notification->data['confirmation'] ? 'Yes' : 'No' }}</li>
    </ul>

    <div style="margin: 30px 0; text-align: center;">
        <a href="{{ $acceptUrl }}"
           style="display: inline-block; background-color: #38a169; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-right: 10px;">
                Accept Request
        </a>

        <a href="{{ $rejectUrl }}"
           style="display: inline-block; background-color: #e53e3e; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                Reject Request
        </a>
    </div>

    <p style="font-size: 14px; color: #718096;">Thank you for being a lifesaver!</p>

    <hr style="margin-top: 40px; border: none; border-top: 1px solid #e2e8f0;">

    <p style="font-size: 12px; color: #a0aec0; text-align: center;">
        This is an automated message from the Blood Donation System.<br>
        &copy; {{ date('Y') }} Blood Donation Team. All rights reserved.
    </p>
</div>

</body>
</html>
