<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Afroditta') }} - Belleza y Estilo</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .font-serif { font-family: 'Cormorant Garamond', serif; }
            .font-sans { font-family: 'Montserrat', sans-serif; }
            
            .blob-1 {
                position: absolute;
                width: 55%;
                height: 100%;
                left: -5%;
                top: 0;
                background: linear-gradient(135deg, #EA4492 0%, #004E9A 50%, #041B2D 100%);
                border-radius: 0 60% 40% 0 / 0 50% 50% 0;
                z-index: 1;
            }
            
            .blob-2 {
                position: absolute;
                width: 120px;
                height: 180px;
                right: 5%;
                top: 10%;
                background: linear-gradient(180deg, #FF9CDA 0%, #EA4492 100%);
                border-radius: 60% 40% 50% 50% / 60% 50% 50% 40%;
                z-index: 1;
            }
            
            .blob-3 {
                position: absolute;
                width: 80px;
                height: 100px;
                right: 0;
                bottom: 15%;
                background: linear-gradient(180deg, #428CD4 0%, #004E9A 100%);
                border-radius: 50% 0 50% 50% / 50% 0 50% 50%;
                z-index: 1;
            }
            
            .blob-4 {
                position: absolute;
                width: 60px;
                height: 80px;
                left: 48%;
                top: 8%;
                background: linear-gradient(180deg, #428CD4 0%, #004E9A 100%);
                border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
                z-index: 2;
            }
            
            .blob-5 {
                position: absolute;
                width: 50px;
                height: 70px;
                left: 45%;
                bottom: 10%;
                background: linear-gradient(180deg, #EA4492 0%, #041B2D 100%);
                border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
                z-index: 2;
            }
            
            .cosmetic-overlay {
                position: absolute;
                left: 0;
                top: 0;
                width: 50%;
                height: 100%;
                z-index: 2;
                background-image: url('{{ asset("images/hero.mp4") }}');
                background-size: cover;
                background-position: center;
                opacity: 0.3;
                mix-blend-mode: overlay;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen bg-white relative overflow-hidden">
            <!-- Decorative Blobs -->
            <div class="blob-1"></div>
            <div class="blob-2"></div>
            <div class="blob-3"></div>
            <div class="blob-4"></div>
            <div class="blob-5"></div>
            
            <!-- Content -->
            <div class="relative z-10 min-h-screen flex">
                <!-- Left Side - Decorative -->
                <div class="hidden lg:flex lg:w-1/2 items-center justify-center p-12">
                    <div class="text-white text-center">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('images/logo-text.png') }}" alt="Afroditta" class="h-20 mx-auto mb-6 filter brightness-0 invert">
                        </a>
                        <p class="text-white/80 text-lg font-light tracking-wide">Tu belleza, nuestra pasión</p>
                    </div>
                </div>
                
                <!-- Right Side - Form -->
                <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
                    <div class="w-full max-w-md">
                        <!-- Logo for mobile -->
                        <div class="lg:hidden text-center mb-8">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('images/logo-text.png') }}" alt="Afroditta" class="h-12 mx-auto">
                            </a>
                        </div>
                        
                        <!-- Form Card -->
                        <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl p-8 border border-gray-100">
                            {{ $slot }}
                        </div>
                        
                        <p class="text-center text-sm text-gray-500 mt-6">
                            &copy; {{ date('Y') }} Afroditta. Todos los derechos reservados.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
