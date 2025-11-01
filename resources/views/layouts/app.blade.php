<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'E-Commerce')</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font: Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #0d1117;
      color: #e6e6e6;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background-color: #161b22 !important;
      border-bottom: 1px solid #30363d;
    }
    .navbar-brand {
      color: #58a6ff !important;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    .nav-link {
      color: #c9d1d9 !important;
      transition: color 0.3s;
    }
    .nav-link:hover {
      color: #58a6ff !important;
    }
    .card {
      background-color: #1c1f26;
      border: 1px solid #30363d;
    }
    .alert {
      border-radius: 0.75rem;
    }
    footer {
      margin-top: 60px;
      background-color: #161b22;
      color: #8b949e;
      text-align: center;
      padding: 20px 0;
      border-top: 1px solid #30363d;
      font-size: 0.9rem;
    }
    .btn-primary {
      background-color: #238636;
      border: none;
    }
    .btn-primary:hover {
      background-color: #2ea043;
    }
    .btn-outline-primary {
      color: #58a6ff;
      border-color: #58a6ff;
    }
    .btn-outline-primary:hover {
      background-color: #58a6ff;
      color: #0d1117;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand" href="{{ route('products.index') }}">🛒 MyStore</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Products</a></li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item me-2">
            <a class="nav-link" href="{{ route('cart.index') }}">
              🛍 Cart ({{ count(session('cart', [])) }})
            </a>
          </li>

          @auth
            @if(auth()->user()->is_admin)
              <li class="nav-item"><a class="nav-link" href="{{ route('admin.products.index') }}">Admin</a></li>
            @endif
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                👤 {{ auth()->user()->name }}
              </a>
              <ul class="dropdown-menu dropdown-menu-dark">
                <li>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item text-danger">Logout</button>
                  </form>
                </li>
              </ul>
            </li>
          @else
            <li class="nav-item"><a class="nav-link btn btn-outline-primary px-3 py-1 ms-2" href="{{ route('login') }}">Login</a></li>
          @endauth
        </ul>
      </div>
    </div>
  </nav>

  <!-- Content -->
  <div class="container py-4">
    @if(session('success'))
      <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
    @endif

    @yield('content')
  </div>

  <!-- Footer -->
  <footer>
    <div>© {{ date('Y') }} MyStore — Crafted with ❤️ in Dark Mode</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
