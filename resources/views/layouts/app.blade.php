<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Fonte de Saber</title>
        <link rel="shortcut icon" href="/img/logo.png" type="image/x-icon">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
         <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
        
        <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Font Awesome (se ainda não estiver incluído) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="/css/main.css"> 


        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .bg-primary {
                background-color: rgb(11, 182, 185);
            }
            .text-primary {
                color: rgb(11, 182, 185);
            }
            .border-primary {
                border-color: rgb(11, 182, 185);
            }
            .hover\:bg-primary:hover {
                background-color: rgb(9, 160, 163);
            }
        </style>
    </head>
   <body class="font-sans antialiased">
    <!-- Header -->
    @include('layouts.header')

    <!-- Conteúdo Dinâmico -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('layouts.footer')
    <script src="/js/main.js"></script>
        </body>
</html>