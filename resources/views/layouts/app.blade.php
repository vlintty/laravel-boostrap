<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        body{
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color:#f8f9fa;
        }

        .navbar{
            box-shadow:0 2px 4px rgba(0,0,0,.1);
            transition:.3s;
        }

        .navbar:hover{
            box-shadow:0 4px 8px rgba(0,0,0,.2);
        }

        .nav-link:hover{
            color: #ffc107 !important;
        }

        footer{
            background:linear-gradient(135deg,#343a40,#495057);
            color:white;
        }

        footer a{
            color:#ffc107;
            font-size:22px;
            transition:.3s;
        }

        /* efek hover ikon */
        footer a:hover{
            color:#ffffff;
            text-shadow:0 0 8px rgba(255,255,255,.7);
            transform:scale(1.2);
        }

        footer a:hover i{
            animation:spin .6s ease;
        }

        @keyframes spin{
            from{ transform:rotate(0); }
            to{ transform:rotate(360deg); }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fa-solid fa-house-chimney me-2"></i>
                Laravel Bootstrap
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="/" class="nav-link active">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="/contact" class="nav-link">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    {{-- CONTENT --}}
    <div class="container py-5 flex-grow-1">
        @yield('content')
    </div>


    {{-- FOOTER --}}
    <footer class="text-white py-4 mt-auto">
        <div class="container">

            <div class="row">
                <div class="col-md-6">
                    <h5>Laravel Bootstrap</h5>
                    <p>Template sederhana untuk aplikasi berbasis Laravel + Bootstrap.</p>
                </div>

                <div class="col-md-6 text-md-end">
                    <p class="mb-2">Ikuti kami:</p>

                    <a href="#" class="me-3"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="me-3"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="me-3"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>

                </div>
            </div>

            <hr class="my-3">

            <div class="text-center">
                © {{ date('Y') }} Laravel Bootstrap — All rights reserved.
            </div>

        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
