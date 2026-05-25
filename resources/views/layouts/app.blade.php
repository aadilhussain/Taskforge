<!DOCTYPE html>
<html>
<head>

    <title>TaskForge</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/tasks">
            🚀 TaskForge
        </a>

        @auth

            <div class="d-flex align-items-center gap-3 text-white">

                <span>
                    Welcome, {{ auth()->user()->name }}
                </span>

                <form method="POST" action="/logout">
                    @csrf

                    <button class="btn btn-danger btn-sm">
                        Logout
                    </button>
                </form>

            </div>

        @endauth

    </div>
</nav>

<div class="container">

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @yield('content')

</div>

</body>
</html>