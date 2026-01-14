<!-- filepath: f:\RedCode Projects\RC-SalesTrackSystem\resources\views\welcome.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sales Tracking System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-gray-900 text-gray-200 min-h-screen relative overflow-auto">
    <!-- Spinner Overlay -->
    <div id="welcome-spinner-overlay" style="position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:9999;background:rgba(0,0,0,0.8);display:flex;align-items:center;justify-content:center;transition:opacity 0.7s cubic-bezier(.4,2,.2,1),visibility 0.7s;opacity:1;visibility:visible;">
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
        <!-- Modern Glassmorphism Card -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="w-full h-full bg-gradient-to-br from-gray-800/10 via-blue-900/10 to-black/30"></div>
        </div>
        <div class="relative w-full max-w-3xl mx-auto px-6 py-12">
            <header class="flex flex-col items-center mb-10">
                <!-- Animated SVG Logo -->
                <div class="mb-2 flex justify-center w-full">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 120" width="400" role="img" aria-labelledby="logoFullTitle logoFullDesc" style="margin-right: -74px;">
                      <title id="logoFullTitle">SalesTrack — Sales Tracking System</title>
                      <desc id="logoFullDesc">Logo mark animates; text fades in.</desc>
                      <style>
                        .bar { fill: #0ea5a4; transform-origin: center bottom; animation: grow 850ms ease-out forwards; }
                        .bar.b2 { fill: #7c3aed; animation-delay: 200ms; }
                        .bar.b3 { fill: #06b6d4; animation-delay: 400ms; }
                        .arrow { stroke: #f59e0b; stroke-width: 4; fill: none; stroke-linecap: round; stroke-linejoin: round;
                                stroke-dasharray: 140; stroke-dashoffset: 140; animation: drawArrow 950ms cubic-bezier(.2,.9,.2,1) forwards; }
                        .pulse { fill: #f97316; animation: pulse 1200ms ease-out infinite; transform-origin: 294px 34px; }
                        .word { font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; font-weight:700; fill:#e6eef6; font-size:34px; opacity:0; animation: fadeIn 600ms 1.1s forwards ease-out; }
                        .tag { font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; font-weight:500; fill:#9fb3c8; font-size:14px; opacity:0; animation: fadeIn 600ms 1.3s forwards ease-out; }

                        @keyframes grow { from { transform: scaleY(0.06); } to { transform: scaleY(1); } }
                        @keyframes drawArrow { to { stroke-dashoffset: 0; } }
                        @keyframes pulse {
                          0% { transform: scale(0.9); opacity: 0.95; }
                          50% { transform: scale(1.35); opacity: 0.35; }
                          100% { transform: scale(0.9); opacity: 0.95; }
                        }
                        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
                      </style>
                      <g transform="translate(18,14)">
                        <rect x="0" y="0" width="100" height="92" rx="14" fill="#081426"/>
                        <rect class="bar b1" x="22" y="32" width="10" height="40" rx="2" />
                        <rect class="bar b2" x="40" y="20" width="10" height="52" rx="2" />
                        <rect class="bar b3" x="58" y="8" width="10" height="64" rx="2" />
                        <path class="arrow" d="M66 16 L80 2 L94 16" transform="" />
                        <path class="arrow" d="M74 8 L74 44" />
                        <circle class="pulse" cx="94" cy="16" r="3.5" />
                      </g>
                      <g transform="translate(140,52)">
                        <text class="word" x="0" y="0">SalesTrack</text>
                        <text class="tag" x="0" y="26">Sales Tracking System</text>
                      </g>
                    </svg>
                </div>
                @if (Route::has('login'))
                    <div class="flex gap-4 mt-4">
                        <a href="{{ route('login') }}"
                           class="login-btn px-6 py-2 rounded-lg bg-gray-800 text-gray-200 font-bold shadow-lg border-2 border-gray-700 transition-all duration-200 relative overflow-hidden">
                            Login
                        </a>
                    </div>
                @endif
            </header>

            <main>
                <div class="text-center mb-10">
                    <h1 class="text-5xl font-extrabold text-gray-200 mb-3 drop-shadow-lg">Track. Analyze. Grow.</h1>
                    <p class="text-lg text-gray-400 mb-6">Modern sales management for your business. Visualize performance, manage users, and optimize revenue with real-time analytics.</p>
                </div>
                <div class="grid gap-8 md:grid-cols-2">
                    <!-- Dashboard Card -->
                    <a href="/dashboard" class="group rounded-2xl bg-gray-800 backdrop-blur-lg shadow-xl p-8 flex flex-col gap-4 border border-gray-700 hover:bg-blue-900/30 transition">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center justify-center rounded-full bg-blue-500/20 p-3">
                                <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </span>
                            <span class="text-xl font-semibold text-gray-200">Dashboard</span>
                        </div>
                        <p class="text-gray-400">Overview of sales, key metrics, and interactive charts for business growth.</p>
                    </a>
                    <!-- Users Card -->
                    <a href="/users" class="group rounded-2xl bg-gray-800 backdrop-blur-lg shadow-xl p-8 flex flex-col gap-4 border border-gray-700 hover:bg-green-900/30 transition">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center justify-center rounded-full bg-green-500/20 p-3">
                                <svg class="h-8 w-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                </svg>
                            </span>
                            <span class="text-xl font-semibold text-gray-200">User Management</span>
                        </div>
                        <p class="text-gray-400">Register users, manage sales team, and control access levels.</p>
                    </a>
                    <!-- Invoices Card -->
                    <a href="/invoices" class="group rounded-2xl bg-gray-800 backdrop-blur-lg shadow-xl p-8 flex flex-col gap-4 border border-gray-700 hover:bg-purple-900/30 transition">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center justify-center rounded-full bg-purple-500/20 p-3">
                                <svg class="h-8 w-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </span>
                            <span class="text-xl font-semibold text-gray-200">Invoice Management</span>
                        </div>
                        <p class="text-gray-400">Create invoices, track payments, and manage billing cycles.</p>
                    </a>
                    <!-- Reports Card -->
                    <a href="/report" class="group rounded-2xl bg-gray-800 backdrop-blur-lg shadow-xl p-8 flex flex-col gap-4 border border-gray-700 hover:bg-orange-900/30 transition">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center justify-center rounded-full bg-orange-500/20 p-3">
                                <svg class="h-8 w-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </span>
                            <span class="text-xl font-semibold text-gray-200">Reports & Analytics</span>
                        </div>
                        <p class="text-gray-400">Detailed sales reports, trends, and custom analytics dashboards.</p>
                    </a>
                </div>
            </main>

            <footer class="mt-12 py-8 text-center text-sm text-gray-500">
                <span class="block">Sales Tracking System v1.0 &mdash; Built with Laravel v{{ Illuminate\Foundation\Application::VERSION }}</span>
                <span class="block mt-2">© {{ date('Y') }} RedCode Solution (Pvt) Ltd. All rights reserved.</span>
            </footer>
        </div>
    </div>

    <style>
        .login-btn::before {
            content: '';
            position: absolute;
            top: var(--y, 50%);
            left: var(--x, 50%);
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.3s, height 0.3s, opacity 0.3s;
            opacity: 0;
            pointer-events: none;
            z-index: 1;
        }
        .login-btn:hover::before {
            width: 120px;
            height: 120px;
            opacity: 1;
        }
        .login-btn {
            position: relative;
            z-index: 2;
            overflow: hidden;
        }
        #cursor-smoke {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 50;
        }
        .smoke-dot {
            position: absolute;
            width: 18px;
            height: 18px;
            background: rgba(156, 163, 175, 0.18); /* Tailwind gray-400/20 */
            border-radius: 50%;
            pointer-events: none;
            box-shadow: 0 2px 12px rgba(156, 163, 175, 0.12);
            transition: opacity 0.3s;
            will-change: transform, opacity;
        }
    </style>
    <script>
        // Gray smoke trail cursor animation
        const smokeContainer = document.getElementById('cursor-smoke');
        let mouseX = window.innerWidth / 2, mouseY = window.innerHeight / 2;
        document.addEventListener('mousemove', e => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        const smokeTrail = [];
        const maxTrail = 18;

        function animateSmoke() {
            // Add new dot at cursor position
            smokeTrail.push({
                x: mouseX,
                y: mouseY,
                opacity: 1
            });
            if (smokeTrail.length > maxTrail) smokeTrail.shift();

            // Clear container
            if (smokeContainer) {
                smokeContainer.innerHTML = '';

                // Draw trail
                smokeTrail.forEach((dot, i) => {
                    const el = document.createElement('div');
                    el.className = 'smoke-dot';
                    // Fade out older dots
                    el.style.opacity = (1 - i / maxTrail) * 0.7;
                    el.style.transform = `translate(${dot.x - 9}px, ${dot.y - 9}px) scale(${0.9 + i / maxTrail * 0.5})`;
                    smokeContainer.appendChild(el);
                });
            }

            requestAnimationFrame(animateSmoke);
        }
        animateSmoke();
    </script>
    <script>
        // Cursor-follow animation for login/register buttons
        document.querySelectorAll('.login-btn').forEach(btn => {
            btn.addEventListener('mousemove', function(e) {
                const rect = btn.getBoundingClientRect();
                btn.style.setProperty('--x', `${e.clientX - rect.left}px`);
                btn.style.setProperty('--y', `${e.clientY - rect.top}px`);
            });
            btn.addEventListener('mouseleave', function() {
                btn.style.setProperty('--x', `50%`);
                btn.style.setProperty('--y', `50%`);
            });
        });
    </script>
    <script>
        // Spinner overlay logic
        window.addEventListener('load', function() {
            const overlay = document.getElementById('welcome-spinner-overlay');
            if (overlay) {
                overlay.style.opacity = '0';
                overlay.style.visibility = 'hidden';
                overlay.style.pointerEvents = 'none';
            }
        });
        // Optional: fallback for slow loads
        setTimeout(function() {
            const overlay = document.getElementById('welcome-spinner-overlay');
            if (overlay) {
                overlay.style.opacity = '0';
                overlay.style.visibility = 'hidden';
                overlay.style.pointerEvents = 'none';
            }
        }, 4000);
    </script>
    <style>
        /* Spinner overlay open animation */
        #welcome-spinner-overlay {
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
