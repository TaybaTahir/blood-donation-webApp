<?php

namespace App\Console\Commands;

use App\Models\BloodRequest;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CloseExpireRequest extends Command
{
    protected $signature = 'app:close-expire-request';
    protected $description = 'Close expired blood requests when needed_by has passed';

    public function handle()
    {
        $now = Carbon::now();

        $expiredRequests = BloodRequest::where('status', '!=', 'closed')
            ->where('needed_by', '<', $now)
            ->get();

        foreach ($expiredRequests as $request) {
            $request->status = 'closed';
            $request->save();

            // update pivot table for all donors linked to this request
            if ($request->donors()->exists()) {
                $request->donors()->updateExistingPivot(
                    $request->donors->pluck('id')->toArray(),
                    ['status' => 'closed']
                );
            }

            $this->info("Request #{$request->id} has been closed.");
        }

        return Command::SUCCESS;
    }
}
