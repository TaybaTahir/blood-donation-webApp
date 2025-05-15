<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Blood Donation Response</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f7fafc; padding: 20px;">
<div style="max-width: 600px; margin: auto; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);">
    <h2 style="color: #2d3748;">Donor Response Notification</h2>
    <p style="font-size: 16px; color: #4a5568;">
        Hello {{ $request->name }},
    </p>
    <p style="font-size: 16px; color: #4a5568;">
        The donor <strong>{{ $donor->name }}</strong> has <strong>{{ $response }}</strong>ed your blood request.
    </p>
    <p style="font-size: 16px; color: #4a5568;">
        You can contact the donor at: <strong>{{ $donor->contact_no ?? 'N/A' }}</strong>
    </p>
    <p style="font-size: 14px; color: #718096; margin-top: 20px;">
        Thank you for using the Blood Donation System.
    </p>
</div>
</body>
</html>
