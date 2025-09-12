<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\BloodRequest;
use App\Models\User;
use App\Notifications\DonationMadeNotification;
use App\Notifications\DonationReceivedNotification;
use App\Notifications\DonorReminderNotification;
use App\Notifications\requestCancelNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class DonationController extends Controller
{
//    view requests
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('Admin')) {
            $requests = BloodRequest::with(['donors' => function ($q) {
                $q->withPivot('status', 'last_reminded_at');
            }])->latest()->paginate(10);

        } elseif ($user->hasRole('Recipient')) {
            $requests = BloodRequest::with(['donors' => function ($q) {
                $q->withPivot('status', 'last_reminded_at');
            }])
                ->where('recipient_id', $user->id)
                ->latest()
                ->paginate(10);

        } else {
            $requests = BloodRequest::whereRaw('1=0')->paginate(10);
        }

        // add can_remind property for EACH request
        foreach ($requests as $req) {
            $req->can_remind = $req->donors->contains(function ($donor) {
                if (!$donor->pivot->last_reminded_at) {
                    return true; // first reminder allowed
                }

                $lastRemindedAt = \Carbon\Carbon::parse($donor->pivot->last_reminded_at)
                    ->setTimezone(config('app.timezone'));
                $now = now()->setTimezone(config('app.timezone'));

                $diff = $lastRemindedAt->diffInMinutes($now, false);

                \Log::info('Reminder check', [
                    'donor_id'        => $donor->id,
                    'last_reminded_at'=> $lastRemindedAt->toDateTimeString(),
                    'now'             => $now->toDateTimeString(),
                    'diff'            => $diff
                ]);

                return $diff >= 1; // show button only if 60+ min passed
            });
        }

        return view('requests.index', compact('requests'));
    }


//destroy request
    public function destroy($id)
    {
        $request = BloodRequest::findOrFail($id);
        $request->delete();
        return redirect()->route('requests.index')->with('success', 'Request deleted successfully!');
    }

 //cencel request
    public function cancelRequest(Request $request, BloodRequest $bloodRequest)
    {
        $user = auth()->user();

        // Authorization
        if (!($user->hasAnyRole(['admin','Admin']) || $user->id === $bloodRequest->recipient_id)) {
            abort(403, 'Unauthorized');
        }

        $bloodRequest->update([
            'status' => 'cancelled',
            'cancel_reason' => $request->input('cancel_reason'),
            'cancelled_by'=> $user->id,
        ]);

        $bloodRequest->donors()->updateExistingPivot(
            $bloodRequest->donors->pluck('id'),
            [
                'status'        => 'cancelled',
                'cancel_reason' => $request->input('cancel_reason'),
                'cancelled_by' => $user->id
            ]
        );
        foreach ($bloodRequest->donors()->get() as $donor) {
            $donor->notify(new requestCancelNotification($bloodRequest));
        }


        return back()->with('success', 'Request cancelled successfully.');
    }

// Cancel for a donor
    public function cancelForDonor(Request $request, BloodRequest $bloodRequest, User $donor)
    {
        $user = auth()->user();

        // Authorization
        if (!($user->hasAnyRole(['admin','Admin']) || $user->id === $bloodRequest->recipient_id || $user->id === $donor->id)) {
            abort(403, 'Unauthorized');
        }

        $bloodRequest->donors()->updateExistingPivot($donor->id, [
            'status'        => 'cancelled',
            'cancelled_by'  => $user->id,
            'cancel_reason' => $request->input('cancel_reason'),
        ]);


        if ($bloodRequest->donors()->wherePivot('status', '!=', 'cancelled')->count() === 0) {
            $bloodRequest->update(['status' => 'cancelled']);
        }
        $donor->notify(new requestCancelNotification($bloodRequest));

        return back()->with('success', 'Donor cancelled successfully.');
    }



    protected function getUserFromToken(Request $request)
    {
        $authHeader = $request->header('Authorization');
        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) return null;

        $token = substr($authHeader, 7);
        $parts = explode('|', $token);

        if (count($parts) !== 2) return null;

        $record = DB::table('personal_access_tokens')
            ->where('id', $parts[0])
            ->where('token', hash('sha256', $parts[1]))
            ->first();

        return $record ? User::find($record->tokenable_id) : null;
    }

    public function store(Request $request)
    {
        $user = auth()->user() ?? $this->getUserFromToken($request);
        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }

        $bloodRequest = BloodRequest::findOrFail($request->input('request_id'));

        $donation = Donation::firstOrCreate(
            [
                'donor_id' => $user->id,
                'recipient_id' => $bloodRequest->recipient_id,
                'blood_request_id' => $bloodRequest->id,
            ]
        );

        $donation->donor_confirmed_at = now();

        $donation->status = ($donation->donor_confirmed_at && $donation->recipient_confirmed_at)
            ? 'confirmed'
            : 'partial';

        $donation->save();

        $user->update([
            'status' => 'Donated',
            'last_donation_date' => now(),
        ]);
        Notification::send(User::where('role', 0)->get(), new DonationMadeNotification($donation));

        $this->checkAndUpdateRequestStatus($bloodRequest->id);
        $this->donationCompleted();

        return $request->expectsJson()
            ? response()->json(['status' => 200, 'message' => 'Donation marked as Donated'])
            : redirect()->back()->with('success', 'Donation marked as Donated.');
    }

    public function markAsReceived(Request $request)
    {
        $user = auth()->user() ?? $this->getUserFromToken($request);
        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }

        $donorId = $request->input('donor_id');
        $requestId = $request->input('request_id');

        $donation = Donation::where([
            ['donor_id', $donorId],
            ['blood_request_id', $requestId],
        ])->first();

        if (!$donation) {
            return redirect()->back()->with('error', 'Donation not found.');
        }

        $donation->recipient_confirmed_at = now();
        $donation->status = ($donation->donor_confirmed_at && $donation->recipient_confirmed_at)
            ? 'confirmed'
            : 'partial';
        $donation->save();

        $requestModel = BloodRequest::find($requestId);
        $confirmedCount = Donation::where('blood_request_id', $requestId)
            ->whereNotNull('donor_confirmed_at')
            ->whereNotNull('recipient_confirmed_at')
            ->count();

        if ($confirmedCount >= $requestModel->required_units) {
            $requestModel->recipient->update(['status' => 'Received']);
        } elseif ($confirmedCount < $requestModel->required_units && $confirmedCount > 0 ) {
            $requestModel->recipient->update(['status' => 'Partial']);
        }

        Notification::send(User::where('role', 0)->get(), new DonationReceivedNotification($donation));

        $this->checkAndUpdateRequestStatus($requestId);

        return $request->expectsJson()
            ? response()->json(['status' => 200, 'message' => 'Donation marked as received'])
            : redirect()->back()->with('success', 'Donation marked as received.');
    }

    private function checkAndUpdateRequestStatus($requestId)
    {
        $bloodRequest = BloodRequest::find($requestId);

        $confirmedCount = Donation::where('blood_request_id', $requestId)
            ->where('status', 'confirmed')
            ->count();

        if ($confirmedCount >= $bloodRequest->required_units) {
            $bloodRequest->status = 'donated';
        } elseif ($confirmedCount >= 1) {
            $bloodRequest->status = 'partial';
        }

        $bloodRequest->save();
    }

    public function donationCompleted(){
        $donations = DB::table('donations')
            ->whereNotNull('donor_confirmed_at')
            ->get();

        foreach ($donations as $donation) {
            DB::table('blood_request_donor')
                ->where('donor_id', $donation->donor_id)
                ->where('blood_request_id', $donation->blood_request_id)
                ->where('status', 'accepted')
                ->update([
                    'status' => 'donated',
                    'updated_at' => now(),
                ]);
        }
    }

    public function remindDonors($requestId)
    {
        $bloodRequest = BloodRequest::with('donors')->findOrFail($requestId);

        foreach ($bloodRequest->donors as $donor) {
            $pivot = $donor->pivot;

            if (in_array($pivot->status, ['donated', 'rejected', 'cancelled'])) {
                continue;
            }

            $lastReminded = $pivot->last_reminded_at ? \Carbon\Carbon::parse($pivot->last_reminded_at) : null;
            if ($lastReminded && now()->diffInMinutes($lastReminded) < 1) {
                continue;
            }

            $donor->notify(new \App\Notifications\DonorReminderNotification($bloodRequest));

            $bloodRequest->donors()->updateExistingPivot($donor->id, [
                'last_reminded_at' => now(),
            ]);
        }

        return back()->with('success', 'Reminder sent to donors successfully!');
    }




}
