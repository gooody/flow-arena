<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-',  session('locale', str_replace('_', '-', app()->getLocale()) )) }}"
>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'Dashboard') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
{{--    <meta name="user-token" content="{{ user_token() }}">--}}
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />

    <meta http-equiv="Expires" content="0" />

{{--    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">--}}

{{--    <meta name="cp-token" content="{{ company_token() }}">--}}
{{--    <link href="{{ mixTs('css/index.css') }}" rel="stylesheet">--}}
{{--    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">--}}
{{--    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">--}}
{{--    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">--}}
{{--    <link rel="manifest" href="/site.webmanifest">--}}
{{--    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#0066ff">--}}
{{--    <meta name="msapplication-TileColor" content="#000000">--}}
{{--    <meta name="theme-color" content="#000000">--}}

{{--    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">--}}
    @vite('resources/css/app.scss')

<?php // echo Illuminate\Support\Facades\Hash::make( 'dev' )  ?>

</head>
<body>
<div id="app">
    <app></app>
</div>

@auth
<script>
    window.isLoggedIn = true;
</script>
@endauth

@vite('resources/js/app.ts')

</body>
</html>
