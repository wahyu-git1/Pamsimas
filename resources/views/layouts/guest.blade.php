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
        <style>
         @keyframes fall {
            to {
                transform: translateY(100vh) scale(0);
                opacity: 0;
            }
        }
        
        .drop {
            animation: fall linear infinite;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-slide-left {
            animation: slideInLeft 0.8s ease-out;
        }

        .animate-slide-right {
            animation: slideInRight 0.8s ease-out;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin-custom {
            animation: spin 0.6s linear infinite;
        }
        </style>
    </head>
    <body  class="min-h-screen bg-gradient-to-br from-indigo-500 via-purple-500 to-purple-700 flex items-center justify-center p-5 overflow-x-hidden relative">     
       <!-- Animated Water Drops Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none" id="waterDrops"></div>

    <div class="relative z-10 w-full max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-center">
        
        <!-- Left Section -->
        <div class="text-white animate-slide-left">
            <!-- Logo -->
            <div class="flex items-center gap-4 mb-8">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-4xl shadow-xl">
                    💧
                </div>
                <div>
                    <h1 class="text-3xl font-bold">PAMSIMAS</h1>
                    <p class="text-sm opacity-90">Penyediaan Air Minum & Sanitasi</p>
                </div>
            </div>

            <!-- Heading -->
            <h2 class="text-5xl font-bold mb-6 leading-tight">
                Kelola Air Bersih Desa Anda dengan Mudah
            </h2>
            <p class="text-lg opacity-90 leading-relaxed mb-8">
                Sistem manajemen air minum dan sanitasi berbasis masyarakat yang modern, efisien, dan terpercaya untuk kesejahteraan desa.
            </p>

            <!-- Features -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md p-4 rounded-xl transition-all hover:bg-white/20 hover:translate-x-2 cursor-pointer">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center text-2xl flex-shrink-0">
                        📊
                    </div>
                    <div>
                        <p class="font-semibold">Monitoring Real-time</p>
                        <p class="text-sm opacity-80">Pantau penggunaan air secara langsung</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md p-4 rounded-xl transition-all hover:bg-white/20 hover:translate-x-2 cursor-pointer">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center text-2xl flex-shrink-0">
                        💰
                    </div>
                    <div>
                        <p class="font-semibold">Manajemen Keuangan</p>
                        <p class="text-sm opacity-80">Kelola iuran dan pembayaran dengan mudah</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md p-4 rounded-xl transition-all hover:bg-white/20 hover:translate-x-2 cursor-pointer">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center text-2xl flex-shrink-0">
                        👥
                    </div>
                    <div>
                        <p class="font-semibold">Data Pelanggan Terintegrasi</p>
                        <p class="text-sm opacity-80">Manajemen pelanggan yang terorganisir</p>
                    </div>
                </div>
            </div>
        </div>

        
                {{ $slot }}

        </div>
        
    </body>
</html>
