<h2>Hello {{ $user->name }}</h2>

<p>Your Premium Subscription has been activated.</p>

<p>
Plan:
{{ $subscription->plan->name }}
</p>

<p>
Amount:
₹{{ $subscription->amount }}
</p>

<p>
Expiry:
{{ \Carbon\Carbon::parse($subscription->ends_at)->format('d M Y') }}
</p>

<p>Thank you for choosing FlavorNest.</p>