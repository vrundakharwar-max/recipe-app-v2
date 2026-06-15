<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use App\Mail\SubscriptionExpiryReminder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class SendSubscriptionExpiryEmails extends Command
{
    protected $signature =
        'subscriptions:expiry-reminders';

    protected $description =
        'Send expiry reminder emails';

    public function handle()
    {
        $subscriptions = Subscription::with('user')

            ->where('status', 'active')

            ->whereIn(
                DB::raw('DATEDIFF(ends_at, CURDATE())'),
                [7, 3, 1]
            )

            ->get();

        foreach ($subscriptions as $subscription) {

            Mail::to(
                $subscription->user->email
            )->send(
                new SubscriptionExpiryReminder(
                    $subscription->user,
                    $subscription
                )
            );
        }

        $this->info(
            'Reminder emails sent successfully.'
        );
    }
}