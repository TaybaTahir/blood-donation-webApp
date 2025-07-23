<!DOCTYPE html>
<html class="{ 'theme-dark': dark }" x-data="data()" lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Blood Donation</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="{{asset('./assets/css/tailwind.output.css')}}" />
    <script src="{{asset('https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js')}}" defer></script>
    <script src="{{asset('./assets/js/init-alpine.js')}}"></script>
    {{--    charts--}}
    <link rel="stylesheet" href="{{asset('https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.css')}}"/>
    <script src="{{asset('https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js')}}" defer></script>
    <script src="{{asset('./assets/js/charts-lines.js')}}" defer></script>
    <script src="{{asset('./assets/js/charts-pie.js')}}" defer></script>

    <!-- Leaflet CSS and JS -->
    <link rel="stylesheet" href="{{asset('https://unpkg.com/leaflet/dist/leaflet.css')}}" />
    <script src="{{asset('https://unpkg.com/leaflet/dist/leaflet.js')}}"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

