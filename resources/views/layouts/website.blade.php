<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AVPRF - Ayurveda Research Foundation</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white text-gray-800 antialiased">

    @include('website.header')
    <main class="w-full min-h-screen">
        @yield('content')
    </main>

    @include('website.footer')

    @stack('scripts')
</body>

</html>
