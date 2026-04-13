<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 leading-normal tracking-normal overflow-x-hidden">
        <div class="min-h-screen bg-slate-50 flex flex-col" style="background-color: #f8fafc !important;">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>

            <footer class="bg-[#0f172a] text-white py-12 mt-auto border-t-4 border-indigo-600">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <div class="flex justify-center items-center gap-3 mb-6">
                        <span class="text-xs font-black tracking-[0.3em] uppercase opacity-90">BIBLIOTECA IPPP</span>
                        <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span>
                        <span class="text-xs font-bold tracking-[0.2em] uppercase opacity-60">ESCUELA DE MARINA MERCANTE</span>
                    </div>
                    
                    <div class="space-y-4">
                        <p class="text-[10px] font-bold tracking-[0.4em] uppercase text-gray-500">
                            PROYECTO INSTITUCIONAL &copy; {{ date('Y') }}
                        </p>
                        
                        <div class="inline-block py-2 px-6 border border-gray-800 rounded-full">
                            <p class="text-xs font-bold tracking-[0.2em] uppercase">
                                <span class="text-gray-400">DESARROLLADO POR</span> 
                                <span class="text-indigo-400 ml-1">ANDRES LANDA</span>
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        @stack('scripts')
    </body>
</html>
