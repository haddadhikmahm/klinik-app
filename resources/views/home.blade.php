<!DOCTYPE html>
<html lang="id" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('assets') }}/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Menu Utama Admin - Klinik App</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    
    <style>
    .hover-elevate {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .hover-elevate:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    </style>
</head>

<body class="bg-white position-relative">
    <!-- Logout Icon Top Right -->
    <div class="position-absolute top-0 end-0 p-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="text-danger fs-3" title="Logout">
                <i class="bx bx-power-off"></i>
            </a>
        </form>
    </div>

    <div class="container-xxl">
        <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="row w-100 d-flex justify-content-center">
                
                <!-- Card Pendaftaran -->
                <div class="col-md-5 col-lg-4 mb-4">
                    <a href="{{ route('appointments.index') }}" class="text-decoration-none">
                        <div class="card h-100 border shadow-sm hover-elevate py-5">
                            <div class="card-body text-center">
                                <div class="avatar avatar-xl mx-auto mb-4">
                                    <span class="avatar-initial rounded-circle bg-label-primary p-4">
                                        <i class="bx bx-calendar bx-lg"></i>
                                    </span>
                                </div>
                                <h2 class="card-title text-primary mb-0 fw-bold">Pendaftaran</h2>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Card Dashboard -->
                <div class="col-md-5 col-lg-4 mb-4">
                    <a href="{{ route('dashboard') }}" class="text-decoration-none">
                        <div class="card h-100 border shadow-sm hover-elevate py-5">
                            <div class="card-body text-center">
                                <div class="avatar avatar-xl mx-auto mb-4">
                                    <span class="avatar-initial rounded-circle bg-label-info p-4">
                                        <i class="bx bx-bar-chart-alt-2 bx-lg"></i>
                                    </span>
                                </div>
                                <h2 class="card-title text-info mb-0 fw-bold">Dashboard</h2>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
