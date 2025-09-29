<!DOCTYPE html>
<html lang="en" data-bs-theme="{{ auth()->check() ? auth()->user()->theme : 'light' }}" dir="ltr" data-layout="vertical" data-card="border">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/favicon.png" />

    <!-- Core Css -->
    <link rel="stylesheet" href="{{ asset('template/css/styles.css') }}" />

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <title>Bantuan Sosial</title>
    <!-- jvectormap  -->
    
    <link rel="stylesheet" href="{{ asset('template/libs/jvectormap/jquery-jvectormap.css') }}">
    <link rel="stylesheet" href="{{ asset('template/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('template/libs/sweetalert2/dist/sweetalert2.min.css') }}">

    <style>
        .colored-toast {
            backdrop-filter: blur(5px);
            background: var(--bs-body-bg, rgba(255, 255, 255, 0.95));
            color: var(--bs-body-color, #333);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
            border-left: 4px solid var(--toast-color);
            border-radius: 12px;
            padding: 16px;
            transform: translateY(15px);
            animation: toast-in 0.3s ease forwards;
        }

        @keyframes toast-in {
            0% {
                transform: translateY(-20px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .colored-toast.swal2-icon-success {
            --toast-color: #4caf50;
        }

        .colored-toast.swal2-icon-error {
            --toast-color: #f44336;
        }

        .colored-toast.swal2-icon-warning {
            --toast-color: #ff9800;
        }

        .colored-toast.swal2-icon-info {
            --toast-color: #2196f3;
        }

        .colored-toast .swal2-title {
            font-size: 16px;
            font-weight: 500;
        }

        .colored-toast .swal2-icon {
            margin: 0 12px 0 0;
            height: 24px;
            width: 24px;
            min-width: 24px;
        }

        .colored-toast .swal2-close {
            color: var(--bs-gray-600, #666);
        }

        [data-bs-theme="dark"] .colored-toast {
            background: rgba(50, 50, 50, 0.95);
            color: #e0e0e0;
        }
    </style>

</head>

<body>
    <div class="preloader">
        <img src="{{ asset('template/images/logos/loader.svg') }}" alt="loader" class="lds-ripple img-fluid" />
    </div>
    <div id="main-wrapper">
        @include('layouts.sidebar')
        <div class="page-wrapper">
            <div class="body-wrapper">
                <div class="container-fluid">
                    <!--  Header Start -->
                    @include('layouts.topbar')
                    <!--  Header End -->

                    <!-- Main Content Start -->
                    @yield('content')

                    <!-- Main Content End -->
                </div>
            </div>
            <script>
                function handleColorTheme(e) {
                    $("html").attr("data-color-theme", e);
                    $(e).prop("checked", !0);
                }
            </script>
            {{-- <button
                class="btn btn-primary p-3 rounded-circle d-flex align-items-center justify-content-center customizer-btn"
                type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
                aria-controls="offcanvasExample">
                <i class="icon ti ti-settings fs-7"></i>
            </button> --}}

            <div class="offcanvas customizer ">


            </div>
        </div>
        <div class="dark-transparent sidebartoggler"></div>
    </div>

    @include('layouts.footer')

    <!-- Import Js Files -->
    <script src="{{ asset('template/js/vendor.min.js') }}"></script>
    <script src="{{ asset('template/libs/simplebar/dist/simplebar.min.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Function to show styled alerts (top center)
    const Toast = Swal.mixin({
        toast: true,
        position: 'top',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        },
        customClass: {
            popup: 'colored-toast',
            title: 'toast-title',
            icon: 'toast-icon'
        }
    });

    function showStyledAlert(type, message) {
        Toast.fire({
            icon: type,
            title: message
        });
    }

    // Listener untuk perubahan tema light/dark
    document.querySelectorAll('input[name="theme-layout"]').forEach((elem) => {
        elem.addEventListener('change', function() {
            if (this.id === 'light-layout' && this.checked) {
                document.documentElement.setAttribute('data-bs-theme', 'light');
            } else if (this.id === 'dark-layout' && this.checked) {
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            }
        });
    });

    // Menampilkan pesan sukses dari controller jika ada
    @if (session('success'))
        showStyledAlert('success', '{{ session('success') }}');
    @endif

    // Menampilkan pesan error dari controller jika ada
    @if (session('error'))
        showStyledAlert('error', '{{ session('error') }}');
    @endif

    // Menampilkan pesan error dari validasi Laravel
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            showStyledAlert('error', '{{ $error }}');
        @endforeach
    @endif

</script>
    
</body>

</html>
