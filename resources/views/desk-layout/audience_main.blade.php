<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ url('assets-audience/bootstrap-5.2.0-dist/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets-audience/audience_style2.css') }}">
    <link rel="stylesheet" href="{{ url('assets-template/css/fontawesome-free/css/all.min.css') }}">

</head>

<body>
    <nav class="navbar navbar-expand-lg bg-light">
        <div class="container-fluid">
            <a class="navbar-brand mb-0 h1 text-muted" href="/">selectapop</a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent"></div>
        </div>
    </nav>


    @yield('content')

    <div class="footer pt-5"></div>

    <script src="{{ url('assets-audience/bootstrap-5.2.0-dist/bootstrap.bundle.min.js') }}"></script>


</body>

</html>