<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Recipe Vault</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background:#f4f6f9;
            font-family:'Segoe UI',sans-serif;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .auth-card{
            width:100%;
            max-width:500px;
            background:#fff;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,.10);
        }

        .auth-logo{
            text-align:center;
            margin-bottom:20px;
            font-size:32px;
            font-weight:700;
            color:#ff6b00;
        }

        .auth-title{
            text-align:center;
            margin-bottom:25px;
            font-weight:700;
        }

        .btn-custom{
            width:100%;
            padding:12px;
            font-size:16px;
            font-weight:600;
        }

    </style>

</head>

<body>

    <div class="auth-card">

        <div class="auth-logo">

            🍴 FlavorNest

        </div>

        @include('components.flash-message')

        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>