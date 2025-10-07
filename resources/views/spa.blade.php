<!DOCTYPE html>
<html lang="en" class="light-style" dir="ltr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Laravue SPA</title>
    <meta name="description" content="" />
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('frestadmin/vendor/fonts/boxicons.css') }}" />
    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('frestadmin/vendor/css/rtl/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('frestadmin/vendor/css/rtl/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('frestadmin/css/demo.css') }}" />
    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('frestadmin/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('frestadmin/vendor/libs/typeahead-js/typeahead.css') }}" />
    <link rel="stylesheet" href="{{ asset('frestadmin/vendor/libs/spinkit/spinkit.css') }}" />
    <!-- Page CSS -->
    <!-- Helpers -->
    <link rel="stylesheet" href="{{ asset('frestadmin/vendor/libs/sweetalert2/sweetalert2.css') }}" />
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div id="app" class="layout-container">
        </div>
    </div>

    {{-- Wajib: helpers + config dulu --}}
    <script src="{{ asset('frestadmin/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('frestadmin/js/config.js') }}"></script>

    {{-- Library --}}
    <script src="{{ asset('frestadmin/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('frestadmin/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('frestadmin/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    {{-- Core menu + main (setelah helpers/config) --}}
    <script src="{{ asset('frestadmin/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('frestadmin/js/main.js') }}"></script>
    <script src="{{ asset('frestadmin/js/cards-actions.js') }}"></script>
    <script src="{{ asset('frestadmin/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>


    @vite(['resources/js/app.js'])
</body>

</html>