@extends('layouts.app')

@section('content')

<div class="container py-5">

<h2 class="mb-4">
Notifications
</h2>

@forelse($notifications as $notification)

<div class="card mb-3">
    <div class="card-body">

        {{ $notification->data['message'] }}

        <div class="text-muted small mt-2">
            {{ $notification->created_at->diffForHumans() }}
        </div>

    </div>
</div>

@empty

<div class="alert alert-info">
    No Notifications Found
</div>

@endforelse

</div>

@endsection