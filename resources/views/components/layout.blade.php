<!DOCTYPE html><html lang="es"><head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mi App Laravel</title>

    <script src="https://cdn.tailwindcss.com"></script> </head><body class="bg-gray-100">



    {{-- Navegación Global --}}

    <nav class="bg-blue-600 p-4 text-white">

        <a href="/" class="font-bold">Inicio</a>

    </nav>



    <main class="container mx-auto mt-4">

        {{ $slot }}

    </main>



    <footer class="text-center mt-10 text-gray-500">

        &copy; 2026 - Sistema de Suscripciones

    </footer></body></html>