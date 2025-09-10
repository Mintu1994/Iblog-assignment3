<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <!-- Scripts -->
   @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
   <script src="//unpkg.com/alpinejs" defer></script>
    {{-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> --}}
</head>
<body class="bg-gray-50 flex min-h-screen overflow-x-hidden">
     @include('admin.layouts.sidebar')
   
    <div class="flex-grow">
        @include('admin.layouts.header')
        <main class="flex-grow"> 
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>