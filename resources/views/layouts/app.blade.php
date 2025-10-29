<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #ffe7f3;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background-color: #ff6fa5;
        }
        .navbar .nav-link, .navbar-brand {
            color: white !important;
            font-weight: 600;
        }
        .navbar .nav-link:hover {
            text-decoration: underline;
        }
        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: #ff6fa5;
            border: none;
        }
        .btn-primary:hover {
            background-color: #ff3f8b;
        }
        .table th {
            background-color: #ff9ac4;
            color: white;
        }
    </style>

</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/">📚 Perpustakaan</a>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="/books">Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/categories">Kategori</a></li>
                <li class="nav-item"><a class="nav-link" href="/publishers">Penerbit</a></li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4">

        {{-- ✅ Notifikasi Sukses --}}
        @if(session('success'))
        <div class="alert alert-success d-flex align-items-center mt-3 shadow"
            style="background:#ffccdf; color:#cc0066; border-radius:12px;">
            <img src="https://media.tenor.com/4mTJlQa8zLkAAAAi/cute-cat-cute.gif" width="50" class="me-3">
            <span style="font-weight:600;">{{ session('success') }}</span>
        </div>
        @endif

        {{-- ✅ Notifikasi Error --}} 
        @if($errors->any())
        <div class="alert alert-danger d-flex align-items-center mt-3 shadow"
            style="background:#ffd6e7; color:#b30059; border-radius:12px;">
            <img src="https://media.tenor.com/ZhRtCJxV0A8AAAAi/cute-cat.gif" width="50" class="me-3">
            <span style="font-weight:600;">
                Ada kesalahan pada input:
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </span>
        </div>
        @endif

        {{-- ✅ Konten Halaman --}}
        @yield('content')

    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
