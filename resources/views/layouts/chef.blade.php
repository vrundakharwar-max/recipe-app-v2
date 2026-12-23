<!DOCTYPE html>
<html>
<head>

    <title>Chef Panel</title>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background:#f4f6f9;
            margin:0;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:#1e293b;
            position:fixed;
            left:0;
            top:0;
        }

        .sidebar h3{
            color:white;
            text-align:center;
            padding:20px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 20px;
            font-size:16px;
        }

        .sidebar a:hover{
            background:#334155;
        }

        .content{
            margin-left:250px;
            padding:25px;
        }

        .topbar{
            background:white;
            padding:15px 25px;
            margin-left:250px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

    </style>

</head>

<body>

@include('layouts.chef-sidebar')

<div class="topbar">

    <div>

        <h4 class="mb-0">
            Chef Panel
        </h4>

    </div>

    <div class="d-flex align-items-center">

    <span class="me-3 fw-bold">
        Welcome,
        {{ auth()->user()->name }}
    </span>

    <div class="dropdown me-4">

    <a href="#"
       class="position-relative text-dark text-decoration-none"
       data-bs-toggle="dropdown">

        <i class="fa-solid fa-bell fs-4"></i>

        @if(auth()->user()->unreadNotifications->count() > 0)

            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                {{ auth()->user()->unreadNotifications->count() }}

            </span>

        @endif

    </a>

    <ul class="dropdown-menu dropdown-menu-end shadow p-2"
        style="width:350px;max-height:400px;overflow-y:auto;">

        <li class="dropdown-header fw-bold">
            Notifications
        </li>

        @forelse(auth()->user()->notifications->take(5) as $notification)

            <li class="border-bottom pb-2 mb-2">

                <div class="small">
                    {{ $notification->data['message'] }}
                </div>

                <small class="text-muted">
                    {{ $notification->created_at->diffForHumans() }}
                </small>

            </li>

        @empty

            <li class="text-center text-muted py-2">
                No Notifications
            </li>

        @endforelse

        <li>
            <a href="{{ route('notifications.index') }}"
               class="dropdown-item text-center text-primary">

                View All Notifications

            </a>
        </li>

    </ul>

</div>

    <form action="{{ route('logout') }}"
          method="POST">

        @csrf

        <button type="submit"
                class="btn btn-danger btn-sm">

            <i class="fa fa-sign-out-alt"></i>

            Logout

        </button>

    </form>

</div>

</div>

<div class="content">

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    @yield('content')

</div>
<script type="module">
if (window.Echo) {
    window.Echo.private('App.Models.User.{{ auth()->id() }}')
        .notification((notification) => {

            alert(notification.message);

            console.log(notification);

        });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>