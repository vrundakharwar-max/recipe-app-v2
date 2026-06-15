@extends('layouts.app')

@section('content')

<div class="alert alert-warning text-center">

    <h2>

        Premium Recipe

    </h2>

    <p>

        Please purchase a subscription
        to view this recipe.

    </p>

    <a
    href="/subscriptions"
    class="btn btn-primary">

        Upgrade Now

    </a>

</div>

@endsection