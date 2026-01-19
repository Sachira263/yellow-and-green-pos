<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Admin | Yellow & Green </title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.png">

    {{-- STYLE CSS --}}
    @include('layouts.adminStyle')
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>

</head>

<body>

    {{-- CONTENT --}}
    @yield('content')


    {{-- JAVA SCRIPT --}}
    {{-- @include('layouts.notification_alerts') --}}
    @include('layouts.adminJs')

</body>

</html>
