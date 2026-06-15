@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2>My Account</h2>

    <div class="card shadow-sm p-4">

        <h4>{{ auth()->user()->name }}</h4>

        <p>
            <strong>Email:</strong>
            {{ auth()->user()->email }}
        </p>

        <p>
            <strong>Role:</strong>
            {{ auth()->user()->role }}
        </p>

        <p>
            <strong>Joined:</strong>
            {{ auth()->user()->created_at->format('d M Y') }}
        </p>

        <div class="mt-3">

            <a href="{{ route('subscription.my') }}"
               class="btn btn-warning">
                My Subscription
            </a>

            <form method="POST"
                  action="{{ route('logout') }}"
                  class="d-inline">
                @csrf

                <button type="submit"
                        class="btn btn-danger">
                    Logout
                </button>
            </form>

        </div>

    </div>

</div>

@endsection