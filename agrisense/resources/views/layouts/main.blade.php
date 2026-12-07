<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AgriSense</title>

    {{-- set tema sebelum halaman tampil supaya tidak berkedip --}}
    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('tema') || 'light');
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <header class="bg-success text-white py-3 text-center">
        <h1 class="h5 mb-0">AgriSense – Monitoring Sensor Pertanian Kabupaten Bandung</h1>
    </header>

    @include('partials.navbar')

    <main class="container py-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-body-tertiary text-center py-3 border-top">
        &copy; 2025 AgriSense Bandung
    </footer>

    {{-- tanda loading --}}
    <div id="loadingOverlay" class="d-none position-fixed top-0 start-0 w-100 h-100 justify-content-center align-items-center"
        style="background: rgba(0,0,0,.4); z-index: 2000;">
        <div class="spinner-border text-light" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function tampilLoading() {
            $('#loadingOverlay').removeClass('d-none').addClass('d-flex');
        }

        function sembunyiLoading() {
            $('#loadingOverlay').removeClass('d-flex').addClass('d-none');
        }

        $(function () {
            // form biasa (bukan AJAX) -> tampilkan loading di tombol saat submit
            $('form.form-loading').on('submit', function () {
                const tombol = $(this).find('button[type="submit"]');
                tombol.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...'
                );
            });

            // tombol mode terang / gelap
            function aturTombolTema() {
                const tema = document.documentElement.getAttribute('data-bs-theme');
                $('#btnTema').text(tema === 'dark' ? '☀️ Terang' : '🌙 Gelap');
            }

            aturTombolTema();

            $('#btnTema').on('click', function () {
                const sekarang = document.documentElement.getAttribute('data-bs-theme');
                const baru = sekarang === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-bs-theme', baru);
                localStorage.setItem('tema', baru);
                aturTombolTema();
            });
        });
    </script>

    @stack('scripts')
</body>
</html>