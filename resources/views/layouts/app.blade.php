<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FlavorNest</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    background:#f8f9fa;
    font-family:'Segoe UI',sans-serif;
}

.navbar{
    background:#fff;
    box-shadow:0 2px 15px rgba(0,0,0,.08);
}

.logo{
    font-size:30px;
    font-weight:700;
    color:#ff6b00;
    text-decoration:none;
}

.page-header{
    background:linear-gradient(135deg,#ff6b00,#ff9d4d);
    color:white;
    padding:80px 0;
    margin-bottom:50px;
}

.page-header h1{
    font-size:55px;
    font-weight:700;
}

.category-card,
.recipe-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    transition:.3s;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.category-card:hover,
.recipe-card:hover{
    transform:translateY(-8px);
}

.category-card img,
.recipe-card img{
    height:250px;
    width:100%;
    object-fit:cover;
}

.footer{
    background:#111;
    color:white;
    margin-top:80px;
    padding:50px 0;
}

.badge-premium{
    background:#ffc107;
    color:black;
}

.badge-free{
    background:#198754;
}

.recipe-card{
    border-radius:20px;
    overflow:hidden;
    background:#fff;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    transition:all .3s ease;
}

.recipe-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}

.recipe-card img{
    height:260px;
    object-fit:cover;
}

</style>
@livewireStyles
</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a href="/" class="logo">
🍴 FlavorNest
</a>
<div class="d-flex align-items-center gap-3">

@if(auth()->check())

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

    <ul class="dropdown-menu dropdown-menu-end p-2"
        style="width:300px">

        @forelse(auth()->user()->notifications->take(5) as $notification)

            <li class="mb-2 border-bottom pb-2">

                {{ $notification->data['message'] }}

                <br>

                <small class="text-muted">
                    {{ $notification->created_at->diffForHumans() }}
                </small>

            </li>

        @empty

            <li>No Notifications</li>

        @endforelse

    </ul>

</div>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="btn btn-danger">
Logout
</button>
</form>

@endif

</div>

</div>

</nav>

@yield('content')

<footer class="footer">

<div class="container text-center">

<h4>FlavorNest</h4>

<p>
Discover amazing recipes from talented chefs worldwide.
</p>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@livewireScripts
</body>
</html>