
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Management')</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous"
    >
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">

            <a class="navbar-brand" href="{{ route('mahasiswa.index') }}">
                Student Management
            </a>

            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('mahasiswa.index') }}">
                    Data Mahasiswa
                </a>

                <a class="nav-link" href="{{ route('mahasiswa.create') }}">
                    Tambah
                </a>
            </div>
            @auth
    <div class="navbar-nav ms-auto align-items-center">
        <span class="navbar-text me-3">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
@endauth

        </div>
    </nav>

    <!-- Content -->
    <main class="container">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="container mt-4 mb-4">
        <hr>
        <small class="text-muted">
            &copy; 2026 Praktikum Pemrograman Web — Laravel 13
        </small>
    </footer>

    <!-- Bootstrap JS -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"
    ></script>

</body>
</html>
