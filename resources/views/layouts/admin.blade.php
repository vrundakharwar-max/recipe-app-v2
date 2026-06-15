<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

       <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">   
    <style>



        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, sans-serif;
            background:#f4f6f9;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:#1e293b;
            position:fixed;
            left:0;
            top:0;
            padding-top:20px;
        }

        .sidebar h3{
            color:white;
            text-align:center;
            margin-bottom:30px;
        }

        .sidebar a{
            display:block;
            color:#cbd5e1;
            padding:15px 20px;
            text-decoration:none;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:#334155;
            color:white;
        }

        .sidebar .active{
            background:#0d6efd;
            color:white;
        }

        .main-content{
            margin-left:250px;
            padding:20px;
        }

        .topbar{
            background:white;
            padding:15px 20px;
            border-radius:10px;
            margin-bottom:20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .dashboard-card{
            border-radius:15px;
            padding:25px;
            color:white;
        }

        .bg-blue{
            background:#0d6efd;
        }

        .bg-green{
            background:#198754;
        }

        .bg-orange{
            background:#fd7e14;
        }

        .bg-red{
            background:#dc3545;
        }

    </style>

</head>
<body>

    @include('layouts.admin-sidebar')

    <div class="main-content">

        <div class="topbar">

            <h4>
                Admin Panel
            </h4>

            <div>

                Welcome,
                {{ auth()->user()->name }}

                <form action="/logout"
                      method="POST"
                      class="d-inline">

                    @csrf

                    <button class="btn btn-danger btn-sm">

                        Logout

                    </button>

                </form>

            </div>

        </div>

        @include('components.flash-message')

        @yield('content')

    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>