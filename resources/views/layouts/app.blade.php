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
    <body class="font-sans antialiased bg-gray-900 text-gray-200 min-h-screen relative overflow-auto">
        <!-- Spinner Overlay -->
        <div id="app-spinner-overlay" style="position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:9999;background:rgba(0,0,0,0.8);display:flex;align-items:center;justify-content:center;transition:opacity 0.7s cubic-bezier(.4,2,.2,1),visibility 0.7s;opacity:1;visibility:visible;">
            <div class="spinner-container" style="display:flex;flex-direction:column;align-items:center;gap:1.5rem;">
                <div class="modern-spinner" style="width:64px;height:64px;display:inline-block;position:relative;">
                    <svg width="64" height="64" viewBox="0 0 64 64">
                        <circle cx="32" cy="32" r="28" stroke="#38bdf8" stroke-width="6" fill="none" opacity="0.18"/>
                        <circle cx="32" cy="32" r="28" stroke="#7c3aed" stroke-width="6" fill="none"
                            stroke-dasharray="44 120" stroke-linecap="round">
                            <animateTransform attributeName="transform" type="rotate" from="0 32 32" to="360 32 32" dur="1.1s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="32" cy="32" r="18" stroke="#f59e0b" stroke-width="4" fill="none"
                            stroke-dasharray="28 56" stroke-linecap="round">
                            <animateTransform attributeName="transform" type="rotate" from="0 32 32" to="-360 32 32" dur="1.5s" repeatCount="indefinite"/>
                        </circle>
                    </svg>
                </div>
                <span style="color:#e2e8f0;font-size:1.2rem;font-weight:500;letter-spacing:0.02em;">Loading SalesTrack...</span>
            </div>
        </div>
        <div class="min-h-screen bg-gray-900">
            <livewire:layout.navigation />

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-gray-800 shadow mt-2">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="pt-16 lg:pl-72">
                {{ $slot }}
            </main>
        </div>
        <script>
            // Spinner overlay logic
            window.addEventListener('load', function() {
                const overlay = document.getElementById('app-spinner-overlay');
                if (overlay) {
                    overlay.style.opacity = '0';
                    overlay.style.visibility = 'hidden';
                    overlay.style.pointerEvents = 'none';
                }
            });
            // Optional: fallback for slow loads
            setTimeout(function() {
                const overlay = document.getElementById('app-spinner-overlay');
                if (overlay) {
                    overlay.style.opacity = '0';
                    overlay.style.visibility = 'hidden';
                    overlay.style.pointerEvents = 'none';
                }
            }, 4000);
        </script>
        <style>
            /* Spinner overlay open animation */
            #app-spinner-overlay {
                transition: opacity 0.7s cubic-bezier(.4,2,.2,1), visibility 0.7s;
            }
            /* Modern spinner animation fallback for browsers without SVG animateTransform */
            .modern-spinner svg circle:nth-child(2) {
                animation: spinner-rotate 1.1s linear infinite;
                transform-origin: 32px 32px;
            }
            .modern-spinner svg circle:nth-child(3) {
                animation: spinner-rotate-reverse 1.5s linear infinite;
                transform-origin: 32px 32px;
            }
            @keyframes spinner-rotate {
                100% { transform: rotate(360deg); }
            }
            @keyframes spinner-rotate-reverse {
                100% { transform: rotate(-360deg); }
            }
        </style>
    </body>
</html>
