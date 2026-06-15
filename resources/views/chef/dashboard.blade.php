@extends('layouts.chef')

@section('content')

<div class="mb-4">

    <h2>
        Welcome Chef,
        {{ auth()->user()->name }}
    </h2>

    <p class="text-muted">
        Manage your recipes and track performance.
    </p>

</div>

<div class="row">

    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white shadow">
            <div class="card-body">
                <h5>Total Recipes</h5>
                <h2>{{ $totalRecipes }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white shadow">
            <div class="card-body">
                <h5>Approved</h5>
                <h2>{{ $approvedRecipes }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white shadow">
            <div class="card-body">
                <h5>Pending</h5>
                <h2>{{ $pendingRecipes }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-danger text-white shadow">
            <div class="card-body">
                <h5>Premium</h5>
                <h2>{{ $premiumRecipes }}</h2>
            </div>
        </div>
    </div>

</div>

<div class="card shadow">
    <div class="card-body">
        <h4>Total Recipe Views</h4>
        <h1>{{ $totalViews }}</h1>
    </div>
</div>

@endsection