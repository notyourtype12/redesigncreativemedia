<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">

<title>@yield('title','Home')</title>

<link href="{{ asset('landingpage/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('landingpage/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
<link href="{{ asset('landingpage/css/main.css') }}" rel="stylesheet">

</head>

<body class="index-page">

@include('landingpage.layout.navbar')

<main class="main">
@yield('content')
</main>

@include('landingpage.layout.footer')

<script src="{{ asset('landingpage/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('landingpage/js/main.js') }}"></script>

</body>
</html>