@extends('layouts.admin')

@section('content')

<h2 class="mb-4">

    Dashboard

</h2>

<div class="row">

    <!-- Total Users -->

    <div class="col-md-3 mb-4">

        <div class="dashboard-card bg-blue shadow">

            <h5>Total Users</h5>

            <h1>

                {{ $totalUsers }}

            </h1>

        </div>

    </div>

    <!-- Total Chefs -->

    <div class="col-md-3 mb-4">

        <div class="dashboard-card bg-green shadow">

            <h5>Total Chefs</h5>

            <h1>

                {{ $totalChefs }}

            </h1>

        </div>

    </div>

    <!-- Admins -->

    <div class="col-md-3 mb-4">

        <div class="dashboard-card bg-orange shadow">

            <h5>Total Admins</h5>

            <h1>

                {{ $totalAdmins }}

            </h1>

        </div>

    </div>

    <!-- Blocked -->

    <div class="col-md-3 mb-4">

        <div class="dashboard-card bg-red shadow">

            <h5>Blocked Users</h5>

            <h1>

                {{ $blockedUsers }}

            </h1>

        </div>

    </div>

</div>

<!-- GRAPH -->

<div class="card shadow border-0 mb-4">

    <div class="card-body">

        <h4 class="mb-4">

            User Statistics

        </h4>

        <canvas id="myChart"></canvas>

    </div>

</div>

<!-- LATEST USERS -->

<div class="card shadow border-0">

    <div class="card-body">

        <h4 class="mb-4">

            Latest Users

        </h4>

        <table class="table table-bordered">

            <thead class="table-dark">

                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>

                </tr>

            </thead>

            <tbody>

                @foreach($latestUsers as $user)

                <tr>

                    <td>

                        {{ $user->id }}

                    </td>

                    <td>

                        {{ $user->name }}

                    </td>

                    <td>

                        {{ $user->email }}

                    </td>

                    <td>

                        {{ $user->role }}

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<!-- CHART JS -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [

            'Users',
            'Chefs',
            'Admins',
            'Blocked'

        ],

        datasets: [{

            label: 'System Statistics',

            data: [

                {{ $totalUsers }},
                {{ $totalChefs }},
                {{ $totalAdmins }},
                {{ $blockedUsers }}

            ],

            borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});

</script>

@endsection