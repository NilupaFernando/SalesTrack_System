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
    <body class="antialiased font-sans bg-gray-900 text-gray-200 min-h-screen relative overflow-auto">
        <!-- Spinner Overlay -->
        <div id="guest-spinner-overlay" style="position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:9999;background:rgba(0,0,0,0.8);display:flex;align-items:center;justify-content:center;transition:opacity 0.7s cubic-bezier(.4,2,.2,1),visibility 0.7s;opacity:1;visibility:visible;">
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
        <div class="relative min-h-screen flex flex-col items-center justify-center z-10">
            <div class="absolute inset-0 pointer-events-none">
                <div class="w-full h-full bg-gradient-to-br from-gray-800/10 via-blue-900/10 to-black/30"></div>
            </div>
            <div class="relative w-full max-w-md mx-auto px-6 py-12">
                <div class="flex flex-col items-center gap-4 mb-8">
                    <a href="/" wire:navigate>
                        <x-application-logo class="w-20 h-20 fill-current text-blue-600 shadow-lg rounded-full bg-blue-600/80 p-3" />
                    </a>
                </div>
                <div class="rounded-2xl bg-gray-800 backdrop-blur-lg shadow-xl p-8 border border-gray-700">
                    {{ $slot }}
                </div>
            </div>
        </div>
        <script>
            // Spinner overlay logic
            window.addEventListener('load', function() {
                const overlay = document.getElementById('guest-spinner-overlay');
                if (overlay) {
                    overlay.style.opacity = '0';
                    overlay.style.visibility = 'hidden';
                    overlay.style.pointerEvents = 'none';
                }
            });
            // Optional: fallback for slow loads
            setTimeout(function() {
                const overlay = document.getElementById('guest-spinner-overlay');
                if (overlay) {
                    overlay.style.opacity = '0';
                    overlay.style.visibility = 'hidden';
                    overlay.style.pointerEvents = 'none';
                }
            }, 4000);
        </script>
        <style>
            /* Spinner overlay open animation */
            #guest-spinner-overlay {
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
