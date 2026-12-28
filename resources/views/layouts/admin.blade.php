
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Restaurant Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Restaurant Admin
        </a>

        <a href="{{ route('categories.index') }}" class="btn btn-outline-light">
            Categories
        </a>

        <a href="{{ route('meals.index') }}" class="btn btn-outline-light">
            Meals
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">
                Logout
            </button>
        </form>

    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
