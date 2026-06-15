<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="/">
            Recipe Vault
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto">

                @guest

                    <li class="nav-item">
                        <a class="nav-link" href="/login">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/register">
                            Register
                        </a>
                    </li>

                @endguest

                @auth

                    @if(auth()->user()->role == 'admin')

                        <li class="nav-item">
                            <a class="nav-link"
                               href="/admin/dashboard">

                                Admin Dashboard

                            </a>
                        </li>

                    @endif

                    @if(auth()->user()->role == 'chef')

                        <li class="nav-item">
                            <a class="nav-link"
                               href="/chef/dashboard">

                                Chef Dashboard

                            </a>
                        </li>

                    @endif

                    <li class="nav-item">

                        <form action="/logout"
                              method="POST">

                            @csrf

                            <button class="btn btn-danger btn-sm">

                                Logout

                            </button>

                        </form>

                    </li>

                @endauth

            </ul>

        </div>

    </div>

</nav>