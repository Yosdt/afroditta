<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Afroditta') }} - @yield('title', 'Tienda de Cosméticos')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-primary: #004E9A;
            --color-primary-dark: #041B2D;
            --color-primary-light: #428CD4;
            --color-accent: #EA4492;
            --color-accent-light: #FF9CDA;
            --color-cream: #faf8f5;
        }
        .font-serif { font-family: 'Cormorant Garamond', serif; }
        .font-sans { font-family: 'Montserrat', sans-serif; }
        .bg-olive { background-color: var(--color-primary); }
        .bg-olive-dark { background-color: var(--color-primary-dark); }
        .bg-cream { background-color: var(--color-cream); }
        .text-olive { color: var(--color-primary); }
        .text-gold { color: var(--color-accent); }
        .border-olive { border-color: var(--color-primary); }
        .hover\:bg-olive:hover { background-color: var(--color-primary); }
        .hover\:bg-olive-dark:hover { background-color: var(--color-primary-dark); }
        .hover\:text-olive:hover { color: var(--color-primary); }
        .hover\:text-olive-dark:hover { color: var(--color-primary-dark); }
        .hover\:border-olive:hover { border-color: var(--color-primary); }
        .ring-olive { --tw-ring-color: var(--color-primary); }
        .focus\:border-olive:focus { border-color: var(--color-primary); }
        .bg-olive\/10 { background-color: rgba(0, 78, 154, 0.1); }
        .group-hover\:bg-olive\/10:hover { background-color: rgba(0, 78, 154, 0.1); }
    </style>
</head>
<body class="bg-cream min-h-screen flex flex-col font-sans">
    <!-- Top Bar -->
    <div class="bg-olive text-white text-center py-2 text-sm tracking-wide">
        <span>Envío gratis en compras mayores a $100.000</span>
        <span class="mx-3">|</span>
        <span>WhatsApp: +57 315 8621942</span>
    </div>

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/logo-text.png') }}" alt="Afroditta" class="h-12 w-auto">
                </a>

                <!-- Navigation Center -->
                <nav class="hidden lg:flex items-center space-x-8 font-serif text-lg">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-olive transition tracking-wide">Inicio</a>
                    <a href="{{ route('shop.index') }}" class="text-gray-700 hover:text-olive transition tracking-wide">Tienda</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-olive transition tracking-wide">Nosotros</a>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-olive transition tracking-wide">Admin</a>
                        @endif
                    @endauth
                </nav>

                <!-- Right Icons -->
                <div class="flex items-center space-x-5">
                    <!-- Search -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="text-gray-700 hover:text-olive transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="absolute right-0 mt-4 w-80 bg-white rounded-lg shadow-xl p-4 z-50">
                            <form action="{{ route('shop.index') }}" method="GET">
                                <input type="text" name="search" value="{{ request('search') }}" 
                                       placeholder="Buscar productos..." 
                                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-olive text-sm">
                            </form>
                        </div>
                    </div>

                    <!-- User -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="text-gray-700 hover:text-olive transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" 
                                 x-transition
                                 class="absolute right-0 mt-4 w-56 bg-white rounded-lg shadow-xl py-2 z-50">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream transition">Mis Pedidos</a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream transition">Mi Perfil</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-cream transition">
                                        Cerrar Sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-olive transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </a>
                    @endauth

                    <!-- Cart -->
                    @auth
                        <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-olive transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            @if(auth()->user()->cart && auth()->user()->cart->getItemCount() > 0)
                                <span class="absolute -top-2 -right-2 bg-olive text-white text-xs font-medium rounded-full w-5 h-5 flex items-center justify-center">
                                    {{ auth()->user()->cart->getItemCount() }}
                                </span>
                            @endif
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 max-w-7xl mx-auto mt-4" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 max-w-7xl mx-auto mt-4" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-olive-dark text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <!-- Brand -->
                <div class="lg:col-span-1">
                    <h3 class="font-serif text-3xl mb-4">Afroditta</h3>
                    <p class="text-white/70 text-sm leading-relaxed">Dedicados a acompañarte en tu proceso de belleza. La experiencia te garantiza un resultado satisfactorio.</p>
                    <div class="flex gap-4 mt-6">
                        <a href="https://www.facebook.com/Afroditta99?locale=es_LA" target="_blank" 
                           class="w-10 h-10 border border-white/30 rounded-full flex items-center justify-center hover:bg-white hover:text-olive transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/afrodittaocana/" target="_blank" 
                           class="w-10 h-10 border border-white/30 rounded-full flex items-center justify-center hover:bg-white hover:text-olive transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="https://wa.me/573158621942" target="_blank" 
                           class="w-10 h-10 border border-white/30 rounded-full flex items-center justify-center hover:bg-white hover:text-olive transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="font-serif text-xl mb-6">Enlaces</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-white/70 hover:text-white transition text-sm">Inicio</a></li>
                        <li><a href="{{ route('shop.index') }}" class="text-white/70 hover:text-white transition text-sm">Tienda</a></li>
                        <li><a href="{{ route('about') }}" class="text-white/70 hover:text-white transition text-sm">Sobre Nosotros</a></li>
                        <li><a href="{{ route('about') }}#contacto" class="text-white/70 hover:text-white transition text-sm">Contacto</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-serif text-xl mb-6">Contacto</h4>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start gap-3 text-white/70">
                            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Cra 13 No. 8-18 Dulce Nombre<br>Ocaña, Colombia</span>
                        </li>
                        <li class="flex items-center gap-3 text-white/70">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>+57 315 8621942</span>
                        </li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h4 class="font-serif text-xl mb-6">Suscripcion</h4>
                    <p class="text-white/70 text-sm mb-4">Suscríbete para recibir ofertas exclusivas y novedades.</p>
                    <form class="flex gap-2">
                        <input type="email" placeholder="Tu email" 
                               class="flex-1 px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-sm text-white placeholder-white/50 focus:outline-none focus:border-white/50">
                        <button type="submit" class="px-4 py-3 bg-white text-olive rounded-lg text-sm font-medium hover:bg-white/90 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-white/10 mt-12 pt-8 text-center text-white/50 text-sm">
                <p>&copy; {{ date('Y') }} Afroditta. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
