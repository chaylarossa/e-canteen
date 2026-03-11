<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Canteen System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    @php($user = auth()->user())
    
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">E-Canteen System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto d-flex gap-2">
                    @auth
                        @if($user->isPenjual())
                            <a class="btn btn-primary" href="{{ route("penjual.dashboard") }}">Dashboard Penjual</a>
                        @elseif($user->isPembeli())
                            <a class="btn btn-primary" href="{{ route("pembeli.dashboard") }}">Dashboard Pembeli</a>
                        @endif
                        
                        <form action="{{ route("logout") }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-outline-danger">Keluar</button>
                        </form>
                    @else
                        <a class="btn btn-outline-primary" href="{{ route("login") }}">Masuk</a>
                        <a class="btn btn-primary" href="{{ route("pembeli.register") }}">Daftar Pembeli</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 100px; padding-bottom: 50px;">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <p class="text-uppercase text-primary fw-semibold mb-2">E-Canteen System</p>
                <h1 class="fw-bold mb-3 display-5">Pre-order kantin sekolah dengan 6 stand, bayar saldo atau cash.</h1>
                <p class="text-muted lead mb-4">Role Penjual dan Pembeli, saldo Canteen Pay global, kode pesanan 5 digit aman, notifikasi status real-time.</p>
                <div class="d-flex gap-2">
                    @auth
                        @if($user->isPembeli())
                            <a class="btn btn-lg btn-primary" href="{{ route("pembeli.stands.index") }}">Pesan Sekarang</a>
                        @elseif($user->isPenjual())
                            <a class="btn btn-lg btn-primary" href="{{ route("penjual.dashboard") }}">Kelola Pesanan</a>
                        @endif
                    @else
                        <a class="btn btn-lg btn-primary" href="{{ route("login") }}">Masuk untuk Mulai</a>
                        @if (Route::has("pembeli.register"))
                            <a class="btn btn-lg btn-outline-secondary" href="{{ route("pembeli.register") }}">Daftar Pembeli</a>
                        @endif
                    @endauth
                </div>
            </div>
            <div class="col-lg-6 text-center">
                 <img src="https://img.freepik.com/free-vector/e-wallet-concept-illustration_114360-7561.jpg" class="img-fluid" style="max-height: 400px;" alt="Illustrasi E-Canteen">
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach(["Kantin 1","Kantin 2","Kantin 3","Kantin 4","Kantin 5","Kantin 6"] as $index => $stand)
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="card text-center h-100 shadow-sm border-0 hover-shadow transition">
                        <div class="card-body">
                            <div class="mb-3 text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-shop" viewBox="0 0 16 16">
                                  <path d="M2.97 1.35A1 1 0 0 1 3.73 1h8.54a1 1 0 0 1 .76.35l2.609 3.044A1.5 1.5 0 0 1 16 5.37v.255a2.375 2.375 0 0 1-4.25 1.458A2.371 2.371 0 0 1 9.875 8 2.37 2.37 0 0 1 8 7.083 2.37 2.37 0 0 1 6.125 8a2.37 2.37 0 0 1-1.875-.917A2.375 2.375 0 0 1 0 5.625V5.37a1.5 1.5 0 0 1 .361-.976l2.61-3.045zm1.78 4.275a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 1 0 2.75 0V5.37a.5.5 0 0 0-.12-.325L12.27 2H3.73L1.12 5.045A.5.5 0 0 0 1 5.37v.255a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0zM1.5 8.5A.5.5 0 0 1 2 9v6h1v-5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5h6V9a.5.5 0 0 1 1 0v6h-1a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5H1.5a.5.5 0 0 1-.5-.5v-6zM4 10h8v4H4v-4z"/>
                                </svg>
                            </div>
                            <h6 class="fw-semibold mb-2">{{ $stand }}</h6>
                            <p class="text-muted small mb-3">Menu unik per stand</p>
                            @auth
                                @if($user->isPembeli())
                                    <a class="btn btn-sm btn-primary w-100" href="{{ route("pembeli.stands.index") }}">Pilih</a>
                                @elseif($user->isPenjual())
                                    <span class="badge bg-secondary">Penjual</span>
                                @endif
                            @else
                                <a class="btn btn-sm btn-outline-primary w-100" href="{{ route("login") }}">Lihat</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <footer class="mt-5 pt-4 border-top text-center text-muted">
            <small>&copy; 2026 E-Canteen system. All rights reserved.</small>
        </footer>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
