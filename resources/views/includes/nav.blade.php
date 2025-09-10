<nav class="navbar navbar-expand-md navbar-light bg-light">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand" href="/">
            <img src="{{ asset('template/images/logo.png') }}" alt="img" class="logo_width" />
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="fa fa-bars"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>

                <!-- About -->
                <li class="nav-item">
                    <a class="nav-link" href="/about">About</a>
                </li>

                @auth
                <li class="nav-item">
                    <a class="nav-link" href="/categories">Kategori</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Berita <span class="sr-only">(current)</span>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink_1">
                        <a class="dropdown-item" href="/news">Tampil Berita</a>
                        <a class="dropdown-item" href="/news/create">Tambah Berita</a>
                    </div>
                </li>
                @endauth

                @guest
                <li class="nav-item">
                    <a class="nav-link bg-primary" href="/login"><span class="text-white">Login</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link bg-primary" href="/register"><span class="text-white">Register</span></a>
                </li>
                @endguest

                @auth
                <li class="nav-item">
                    <a class="nav-link bg-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
