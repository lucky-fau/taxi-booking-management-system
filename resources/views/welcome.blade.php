<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', scrolled: false }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SmartTaxi') }} - Taxi Booking & Ride Management System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|poppins:300,400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen bg-gradient-to-br from-blue-50 via-white to-cyan-50 dark:from-gray-950 dark:via-gray-900 dark:to-slate-900">
    <!-- Background Patterns -->
    <div class="fixed inset-0 pointer-events-none" 
         style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%232563EB\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
    </div>
    <div class="fixed inset-0 pointer-events-none dark:opacity-30" 
         style="background-image: url('data:image/svg+xml,%3Csvg width=\"100\" height=\"100\" viewBox=\"0 0 100 100\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cpath d=\"M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z\" fill=\"%232563EB\" fill-opacity=\"0.08\" fill-rule=\"evenodd\"/%3E%3C/svg%3E');">
    </div>

    <!-- Navigation -->
    <nav class="navbar-blur fixed w-full z-50" x-bind:class="{ 'shadow-sm': scrolled }" x-init="scrolled = false; window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 })">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-2">
                    <div class="flex-shrink-0 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-lg p-2">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10m10 0h4m-4 0H9m4 0V7a1 1 0 011-1h3a1 1 0 011 1v9"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-gradient">SmartTaxi</span>
                </div>
                <div class="flex items-center space-x-3">
                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" class="theme-toggle p-2.5 rounded-xl glass dark:glass-dark text-gray-500 dark:text-gray-400 hover:text-primary-500 dark:hover:text-secondary-400 transition-all">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>

                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-primary px-5 py-2.5 text-sm font-medium rounded-xl">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 dark:text-gray-300 hover:text-primary-500 dark:hover:text-secondary-400 text-sm font-medium transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-primary px-5 py-2.5 text-sm font-medium rounded-xl">Get Started</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative overflow-hidden pt-20">
        <!-- Animated gradient background -->
        <div class="absolute inset-0 bg-animated"
             style="background: linear-gradient(135deg, rgba(37,99,235,0.08) 0%, rgba(6,182,212,0.06) 25%, rgba(37,99,235,0.04) 50%, rgba(6,182,212,0.08) 75%, rgba(37,99,235,0.06) 100%); background-size: 400% 400%;">
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
            <div class="text-center max-w-4xl mx-auto">
                <!-- Badge -->
                <div class="inline-flex items-center px-4 py-1.5 rounded-full glass dark:glass-dark text-sm font-medium text-primary-600 dark:text-secondary-400 mb-8 shadow-sm">
                    <span class="pulse-dot w-2 h-2 inline-block mr-2"></span>
                    Trusted transportation platform in Rwanda
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-bold text-gray-900 dark:text-white leading-tight">
                    <span class="text-gradient">Smart Taxi</span>
                    <br>Booking & Ride Management
                </h1>
                <p class="mt-6 text-lg sm:text-xl text-gray-600 dark:text-gray-300 max-w-2xl mx-auto leading-relaxed">
                    Modern, reliable, and efficient taxi service platform. Book rides, track drivers, and manage your transportation needs across <span class="font-semibold text-primary-500 dark:text-secondary-400">Rwanda</span>.
                </p>
                
                <!-- CTA Buttons -->
                <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary px-8 py-4 rounded-xl text-lg font-semibold inline-flex items-center justify-center">
                            Go to Dashboard
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary px-8 py-4 rounded-xl text-lg font-semibold inline-flex items-center justify-center">
                            Create Free Account
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <a href="{{ route('login') }}" class="px-8 py-4 glass-card dark:glass-card-dark rounded-xl text-lg font-semibold text-gray-700 dark:text-gray-300 hover:text-primary-500 dark:hover:text-secondary-400 transition-all inline-flex items-center justify-center">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Curved divider -->
        <div class="relative">
            <div class="absolute inset-x-0 bottom-0">
                <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                    <path d="M0 60V0C240 30 480 45 720 45C960 45 1200 30 1440 0V60H0Z" class="fill-white/60 dark:fill-gray-900/60"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="relative bg-white/70 dark:bg-gray-900/50 backdrop-blur-xl py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-xs font-semibold tracking-widest uppercase text-primary-500 dark:text-secondary-400">Why Choose Us</span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white">Built for Rwanda's Modern Transportation</h2>
                <p class="mt-4 text-lg text-gray-500 dark:text-gray-400">Experience the future of taxi services with SmartTaxi</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass-card dark:glass-card-dark rounded-2xl p-8 text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="bg-gradient-to-br from-primary-500 to-secondary-500 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-5 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Easy Booking</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">Book rides in seconds with our simple and intuitive platform. No complicated processes.</p>
                </div>

                <div class="glass-card dark:glass-card-dark rounded-2xl p-8 text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="bg-gradient-to-br from-primary-500 to-secondary-500 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-5 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Verified Drivers</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">All our drivers are verified, licensed, and professionally trained for your safety.</p>
                </div>

                <div class="glass-card dark:glass-card-dark rounded-2xl p-8 text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="bg-gradient-to-br from-primary-500 to-secondary-500 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-5 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Safe & Secure</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">Real-time tracking, secure payments, and 24/7 support for peace of mind.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="relative bg-gradient-to-r from-primary-500 via-primary-600 to-secondary-600 py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-10" 
             style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23FFFFFF\" fill-opacity=\"0.3\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="glass rounded-2xl p-6 backdrop-blur-sm" style="background: rgba(255,255,255,0.1);">
                    <p class="text-4xl font-bold text-white">100+</p>
                    <p class="text-blue-100 mt-1 text-sm font-medium">Verified Drivers</p>
                </div>
                <div class="glass rounded-2xl p-6 backdrop-blur-sm" style="background: rgba(255,255,255,0.1);">
                    <p class="text-4xl font-bold text-white">500+</p>
                    <p class="text-blue-100 mt-1 text-sm font-medium">Happy Customers</p>
                </div>
                <div class="glass rounded-2xl p-6 backdrop-blur-sm" style="background: rgba(255,255,255,0.1);">
                    <p class="text-4xl font-bold text-white">1,000+</p>
                    <p class="text-blue-100 mt-1 text-sm font-medium">Rides Completed</p>
                </div>
                <div class="glass rounded-2xl p-6 backdrop-blur-sm" style="background: rgba(255,255,255,0.1);">
                    <p class="text-4xl font-bold text-white">98%</p>
                    <p class="text-blue-100 mt-1 text-sm font-medium">Satisfaction Rate</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="relative bg-white/70 dark:bg-gray-900/50 backdrop-blur-xl py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white">Ready to Get Started?</h2>
            <p class="mt-4 text-lg text-gray-500 dark:text-gray-400">Join SmartTaxi today and experience the best taxi booking service in Rwanda.</p>
            <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary px-8 py-3 rounded-xl text-lg font-semibold inline-flex items-center justify-center">
                        Go to Dashboard
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary px-8 py-3 rounded-xl text-lg font-semibold inline-flex items-center justify-center">
                        Create Your Account
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 dark:bg-gray-950 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-gradient-to-r from-primary-500 to-secondary-500 rounded-lg p-1.5">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10m10 0h4m-4 0H9m4 0V7a1 1 0 011-1h3a1 1 0 011 1v9"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">SmartTaxi</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">Smart Taxi Booking & Ride Management System — Built for Rwanda's modern transportation needs.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Services</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Safety</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>Kigali, Rwanda</li>
                        <li>info@smarttaxi.rw</li>
                        <li>+250 788 000 000</li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-gray-800 text-center">
                <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} SmartTaxi. All rights reserved. Built for Rwanda.</p>
            </div>
        </div>
    </footer>

    <script>
        // Prevent flash of wrong theme
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>
</body>
</html>
