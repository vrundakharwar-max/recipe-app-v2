<h2>Hello {{ $user->name }}</h2>

<p>
Your FlavorNest Premium subscription will expire on:
</p>

<h3>
{{ \Carbon\Carbon::parse($subscription->ends_at)->format('d M Y') }}
</h3>

<p>
Renew now to continue enjoying premium recipes and chef content.
</p>

<p>
Thank you,<br>
FlavorNest Team
</p>