<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Primary Meta Tags -->
    <title>@yield('title', 'SITARA - Sistem Informasi Tanah dan Arsip')</title>
    <meta name="title" content="@yield('meta_title', 'SITARA - Sistem Informasi Tanah dan Arsip')">
    <meta name="description" content="@yield('meta_description', 'Sistem informasi pengelolaan data tanah dan arsip untuk pencarian dan dokumentasi yang efisien')">
    <meta name="keywords" content="@yield('meta_keywords', 'sistem informasi, tanah, arsip, dokumentasi, pengelolaan data')">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', 'SITARA - Sistem Informasi Tanah dan Arsip')">
    <meta property="og:description" content="@yield('og_description', 'Sistem informasi pengelolaan data tanah dan arsip untuk pencarian dan dokumentasi yang efisien')">
    <meta property="og:image" content="@yield('og_image', asset('images/sitara-logo.png'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('twitter_title', 'SITARA - Sistem Informasi Tanah dan Arsip')">
    <meta property="twitter:description" content="@yield('twitter_description', 'Sistem informasi pengelolaan data tanah dan arsip untuk pencarian dan dokumentasi yang efisien')">
    <meta property="twitter:image" content="@yield('twitter_image', asset('images/sitara-logo.png'))">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- jQuery UI for autocomplete -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])


    <style>
        .swal2-container {
            z-index: 99999 !important;
        }

        .swal2-popup {
            border-radius: 1rem !important;
        }

        .swal2-backdrop-show {
            background: rgba(0, 0, 0, 0.5) !important;
            backdrop-filter: blur(3px) !important;
        }

        /* Mempercepat animasi default SweetAlert2 */
        .swal2-show {
            animation: swal2-show 0.2s !important;
            /* Dari 0.3s */
        }

        .swal2-hide {
            animation: swal2-hide 0.1s !important;
            /* Dari 0.15s */
        }

        .swal2-animate-success-icon {
            animation: swal2-animate-success-line-tip 0.3s !important;
            /* Dari 0.75s */
        }
    </style>
</head>

<body x-data="{ page: 'comingSoon', 'loaded': true, 'darkMode': false, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }" x-init="darkMode = JSON.parse(localStorage.getItem('darkMode'));
$watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))" :class="{ 'dark bg-gray-900': darkMode === true }">

    @include('layouts.partials.preloader')

    @yield('content')

    <script>
        // Konfigurasi dasar SweetAlert2 dengan durasi yang lebih cepat
        const sweetAlertConfig = {
            position: 'center',
            allowOutsideClick: false,
            showClass: {
                popup: 'swal2-show',
                backdrop: 'swal2-backdrop-show',
                icon: 'swal2-icon-show'
            },
            hideClass: {
                popup: 'swal2-hide',
                backdrop: 'swal2-backdrop-hide',
                icon: 'swal2-icon-hide'
            },
            customClass: {
                container: 'swal2-container',
                popup: 'swal2-popup',
                backdrop: 'swal2-backdrop-show'
            }
        };

        // Alert Success dengan durasi lebih singkat
        @if (session('success'))
            Swal.fire({
                ...sweetAlertConfig,
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 1500, // Dari 3000
                timerProgressBar: true
            });
        @endif

        // Alert Error
        @if (session('error'))
            Swal.fire({
                ...sweetAlertConfig,
                icon: 'error',
                title: 'Error!',
                text: "{{ session('error') }}",
                confirmButtonColor: '#3085d6',
                showConfirmButton: true
            });
        @endif

        // Konfirmasi Delete dengan transisi lebih cepat
        function confirmDelete(formId) {
            Swal.fire({
                ...sweetAlertConfig,
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        // Validasi Error
        function showValidationErrors(errors) {
            const errorMessages = Object.values(errors).flat();
            Swal.fire({
                ...sweetAlertConfig,
                icon: 'error',
                title: 'Validasi Gagal',
                html: errorMessages.join('<br>'),
                confirmButtonColor: '#3085d6'
            });
        }

        // Success Message dengan durasi lebih singkat
        function showSuccessMessage(message) {
            Swal.fire({
                ...sweetAlertConfig,
                icon: 'success',
                title: 'Berhasil!',
                text: message,
                showConfirmButton: false,
                timer: 1000, // Dari 2000
                timerProgressBar: true
            });
        }

        // File Error
        function showFileError(message) {
            Swal.fire({
                ...sweetAlertConfig,
                icon: 'error',
                title: 'Upload Gagal',
                text: message,
                confirmButtonColor: '#3085d6'
            });
        }
    </script>

</body>

</html>
