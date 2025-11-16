<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title','Admin - Nexora')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root{ --nx:#1E90FF }
    html,body{ font-family:'Poppins', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background:#F8F9FA }
    .nx-nav{ background:#fff; box-shadow:0 2px 12px rgba(0,0,0,.06) }
    .nav-link.active{ color:var(--nx)!important; font-weight:600 }
    .btn-primary{ background-color:var(--nx); border-color:var(--nx) }
    .btn-primary:hover{ background-color:#1877D8; border-color:#1877D8 }
    .card{ border:0; box-shadow:0 6px 20px rgba(0,0,0,.06); border-radius:12px }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg nx-nav sticky-top">
    <div class="container">
      <a class="navbar-brand fw-semibold" href="/admin">Nexora Admin</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#admNav"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="admNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link {{ request()->is('admin') ? 'active' : '' }}" href="/admin">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('admin/galeri*') ? 'active' : '' }}" href="/admin/galeri">Galeri</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('admin/kategori*') ? 'active' : '' }}" href="/admin/kategori">Kategori</a></li>
          <li class="nav-item">
            <form method="POST" action="/logout" class="ms-lg-3">
              @csrf
              <button class="btn btn-sm btn-outline-danger" type="submit">Logout</button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    @yield('content')
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
