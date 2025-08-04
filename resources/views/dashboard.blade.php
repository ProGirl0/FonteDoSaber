<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View com Dropdown</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Estilos (pode usar Vite se estiver configurado) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Inclua Alpine.js, se os seus componentes Blade usarem -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen flex items-center justify-center">

    {{-- Dropdown Component --}}
    <x-dropdown align="right" width="48">
        <x-slot name="trigger">
            <button class="flex items-center text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                <div>Menu</div>

                <div class="ml-1">
                    <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                        <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" />
                    </svg>
                </div>
            </button>
        </x-slot>

        <x-slot name="content">
            <x-dropdown-link href="/profile">
                {{ __('Profile') }}
            </x-dropdown-link>
            <x-dropdown-link href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                {{ __('Logout') }}
            </x-dropdown-link>

            <form id="logout-form" method="POST" action="/logout" class="hidden">
                @csrf
            </form>
        </x-slot>
    </x-dropdown>

</body>
</html>
