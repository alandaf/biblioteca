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
        <!-- High Contrast & Theme Styles -->
        <style>
            :root {
                @php
                    $themeColors = ['standard' => '#4f46e5', 'ocean' => '#0ea5e9', 'emerald' => '#10b981', 'midnight' => '#1e293b'];
                    $currentTheme = Auth::user()->theme_preference ?? 'standard';
                    $primaryColor = $themeColors[$currentTheme] ?? '#4f46e5';
                @endphp
                --theme-primary: {{ $primaryColor }};
            }
            .high-contrast {
                background-color: #ffffff !important;
                color: #000000 !important;
            }
            .high-contrast *, .high-contrast p, .high-contrast span, .high-contrast h1, .high-contrast h2, .high-contrast h3, .high-contrast h4, .high-contrast h5, .high-contrast h6, .high-contrast a, .high-contrast label {
                color: #000000 !important;
                font-weight: 800 !important;
                --tw-text-opacity: 1 !important;
                text-shadow: none !important;
            }
            .high-contrast div, .high-contrast section, .high-contrast nav, .high-contrast main, .high-contrast body {
                background-color: #ffffff !important;
                background-image: none !important;
                border-color: #000000 !important;
            }
            .high-contrast .bg-indigo-600, .high-contrast .bg-indigo-900, .high-contrast button {
                background-color: #000000 !important;
                color: #ffffff !important;
                border: 2px solid #000000 !important;
            }
            .high-contrast .bg-white { background-color: #ffffff !important; border: 1px solid #000 !important; }
            .high-contrast input, .high-contrast select, .high-contrast textarea {
                background-color: #ffffff !important;
                border: 2px solid #000000 !important;
                color: #000000 !important;
            }
            
            /* Theme Color Overrides */
            .theme-ocean { --theme-primary: #0ea5e9; }
            .theme-emerald { --theme-primary: #10b981; }
            .theme-midnight { --theme-primary: #1e293b; }
            .theme-standard { --theme-primary: #4f46e5; }

            /* Aplicación Global del Tema */
            .bg-indigo-600, .bg-indigo-900, .bg-indigo-500, .bg-indigo-700 { background-color: var(--theme-primary) !important; }
            .text-indigo-600, .text-indigo-900, .text-indigo-950, .text-indigo-500, .text-indigo-400 { color: var(--theme-primary) !important; }
            .border-indigo-600, .border-indigo-500, .border-indigo-400 { border-color: var(--theme-primary) !important; }
            
            /* Navegación y Títulos */
            nav a, h2, h3, h4, h5, .nav-link-active { color: var(--theme-primary) !important; }
            .active-nav-border { border-bottom-color: var(--theme-primary) !important; }
            
            /* Efectos de Hover */
            .hover\:bg-indigo-700:hover, .hover\:bg-indigo-600:hover { filter: brightness(0.9); }
            .hover\:text-indigo-600:hover { opacity: 0.8; }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 leading-normal tracking-normal overflow-x-hidden {{ Auth::user()->theme_preference ? 'theme-' . Auth::user()->theme_preference : '' }} {{ Auth::user()->high_contrast ? 'high-contrast' : '' }}">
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
                                <span class="text-indigo-400 ml-1">ANDRES LANDA FIGUEROA</span>
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        @stack('scripts')
    </body>
</html>
