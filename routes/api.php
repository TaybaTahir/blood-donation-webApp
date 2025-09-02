<?php

use App\Http\Controllers\DonationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RequestController;
use App\Models\BloodRequest;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipientController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

Route::get('/findDonors', [RecipientController::class, 'findDonors']);

Route::post('/login', [RegisterController::class, 'apiLogin']);
Route::post('/register', [RegisterController::class, 'register']);

Route::post('/logout', function (Request $request) {
    $authHeader = $request->header('Authorization');

    if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
        return response()->json(['error' => 'Token not provided'], 401);
    }

    $token = substr($authHeader, 7);
    $parts = explode('|', $token);

    if (count($parts) !== 2) {
        return response()->json(['error' => 'Malformed token'], 401);
    }

    $tokenId = $parts[0];
    $tokenPlain = $parts[1];

    $deleted = DB::table('personal_access_tokens')
        ->where('id', $tokenId)
        ->where('token', hash('sha256', $tokenPlain))
        ->delete();

    if ($deleted) {
        return response()->json(['message' => 'Logout successful'], 200);
    } else {
        return response()->json(['error' => 'Invalid token'], 401);
    }
});

Route::get('/profile', function (Request $request) {
    $authHeader = $request->header('Authorization'); // Bearer 28|abcxyz...

    if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
        return response()->json(['error' => 'Token not provided'], 401);
    }

    $token = substr($authHeader, 7); // full token
    $parts = explode('|', $token);

    if (count($parts) !== 2) {
        return response()->json(['error' => 'Malformed token'], 401);
    }

    $tokenId = $parts[0];
    $tokenPlain = $parts[1];

    $tokenRecord = DB::table('personal_access_tokens')
        ->where('id', $tokenId)
        ->where('token', hash('sha256', $tokenPlain))
        ->first();

    if (!$tokenRecord) {
        return response()->json(['error' => 'Invalid token'], 401);
    }

    $user = \App\Models\User::find($tokenRecord->tokenable_id);

    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }

    return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'blood_group' => $user->blood_group,
        'city' => $user->location->city,
        'dob' => $user->dob,
        'contact_no' => $user->contact_no,
        'gender' => $user->gender,
        'address' => $user->address,
        'profile_pic' => $user->profile_pic ? asset($user->profile_pic) : null,
    ]);
});
Route::post('/request-blood', [RequestController::class, 'submitRequest']);

Route::get('/notifications', [NotificationController::class, 'index']);
Route::post('/notifications/{id}/accept', [NotificationController::class, 'accept']);
Route::post('/notifications/{id}/reject', [NotificationController::class, 'reject']);
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);


Route::get('/accepted-requests', function (Request $request) {
    $authHeader = $request->header('Authorization');

    if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
        return response()->json(['error' => 'Token not provided'], 401);
    }

    $token = substr($authHeader, 7);
    $parts = explode('|', $token);

    if (count($parts) !== 2) {
        return response()->json(['error' => 'Malformed token'], 401);
    }

    $tokenId = $parts[0];
    $tokenPlain = $parts[1];

    $tokenRecord = DB::table('personal_access_tokens')
        ->where('id', $tokenId)
        ->where('token', hash('sha256', $tokenPlain))
        ->first();

    if (!$tokenRecord) {
        return response()->json(['error' => 'Invalid token'], 401);
    }

    $user = User::find($tokenRecord->tokenable_id);

    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }

    $query = BloodRequest::query();

    if ($user->role == 1) { // Donor
        $query->whereHas('donors', function ($q) use ($user) {
            $q->where('donor_id', $user->id)
                ->whereIn('blood_request_donor.status', ['accepted', 'donated']);
        });
    } elseif ($user->role == 2) { // Recipient
        $query->where('recipient_id', $user->id)
            ->whereHas('donors', function ($q) {
                $q->whereIn('blood_request_donor.status', ['accepted', 'donated']);
            });
    }

    $requests = $query->with([
        'recipient',
        'donations.donor',
        'donors' => function ($q) {
            $q->withPivot('status', 'donor_id', 'blood_request_id');
        }
    ])->get();

    if ($user->role == 1) {
        foreach ($requests as $req) {
            $pivot = $req->donors->firstWhere('id', $user->id)?->pivot;
            $req->pivot_status = $pivot?->status ?? 'pending';
        }
    }
    if ($user->role == 2) { // Recipient
        foreach ($requests as $req) {
            $req->pivot_status = $req->status ?? 'pending'; // e.g., 'pending', 'matched', 'received'
        }
    }

    return response()->json([
        'user_id' => $user->id,
        'role' => $user->role,
        'requests_found' => $requests->count(),
        'requests' => $requests,
    ]);
});


Route::post('/donation/store', [DonationController::class, 'store']);
Route::post('/donation/markAsReceived', [DonationController::class, 'markAsReceived']);

