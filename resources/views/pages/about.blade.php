@extends('layouts.shop')

@section('title', 'Sobre Nosotros')

@section('content')
<!-- Hero Section -->
<div class="bg-olive py-20 text-center">
    <div class="max-w-4xl mx-auto px-4">
        <p class="text-white/70 text-sm tracking-[0.3em] uppercase mb-4">Conócenos</p>
        <h1 class="font-serif text-5xl md:text-6xl text-white mb-6">Sobre Afroditta</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Tu espacio en Ocaña donde la moda, el estilo y la autenticidad se encuentran.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    <!-- About Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 mb-20">
        <div>
            <p class="text-olive text-sm tracking-[0.2em] uppercase mb-3">Nuestra Esencia</p>
            <h2 class="font-serif text-4xl text-gray-800 mb-6">Bienvenido a Afroditta</h2>
            <p class="text-gray-600 mb-4 leading-relaxed">
                Nacimos con la idea de ofrecer prendas y accesorios modernos, de calidad y al alcance de todos, 
                pensando en mujeres y hombres que no temen destacar con su propio estilo.
            </p>
            <p class="text-gray-600 mb-6 leading-relaxed">
                <em>"Dedicados a acompañarte en tu proceso de belleza"</em>, Afroditta cuenta con asesores 
                capaces de guiarte de la mejor manera a la hora de comprar artículos de belleza. Contamos con 
                asesores para tintes, cosméticos, maquillaje. La experiencia te garantiza un resultado satisfactorio.
            </p>
            <p class="text-olive font-serif text-2xl">¡Te esperamos!</p>
        </div>
        <div class="bg-cream p-10">
            <p class="text-olive text-sm tracking-[0.2em] uppercase mb-3">Cómo Empezamos</p>
            <h3 class="font-serif text-3xl text-gray-800 mb-4">Nuestra Historia</h3>
            <p class="text-gray-600 leading-relaxed">
                Afroditta nació del sueño de crear una tienda cercana, amigable y humana. Vimos la necesidad 
                en nuestra ciudad: un lugar donde encontrar moda actual, con buen gusto y sin complicaciones. 
                Así, con esfuerzo y dedicación, abrimos nuestras puertas para dar vida a un proyecto propio, 
                en el que cada prenda, cada cliente, cuenta.
            </p>
        </div>
    </div>

    <!-- Store Image -->
    <div class="mb-20">
        <div class="relative overflow-hidden rounded-lg shadow-lg" style="aspect-ratio: 16/9;">
            <img src="{{ asset('images/afroditta.png') }}" 
                 alt="Local Afroditta en Ocaña" 
                 class="w-full h-full block" 
                 style="display: block; object-fit: cover; object-position: center; transform: scale(1.05);">
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-8">
                <h3 class="font-serif text-3xl text-white mb-2">Nuestro Local</h3>
                <p class="text-white/80">Carrera 13 No. 8-18 Dulce Nombre, Ocaña - Colombia</p>
            </div>
        </div>
    </div>

    <!-- Values Section -->
    <div class="mb-20">
        <div class="text-center mb-12">
            <p class="text-olive text-sm tracking-[0.2em] uppercase mb-3">Lo Que Nos Define</p>
            <h2 class="font-serif text-4xl text-gray-800 mb-4">Nuestra Misión y Valores</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">En Afroditta creemos en:</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="w-20 h-20 bg-cream rounded-full flex items-center justify-center mx-auto mb-5 group-hover:bg-olive/10 transition">
                    <svg class="w-8 h-8 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-xl text-gray-800 mb-2">La Autenticidad</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Cada persona es única, y nuestra misión es ofrecer prendas que realcen esa individualidad.</p>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-cream rounded-full flex items-center justify-center mx-auto mb-5 group-hover:bg-olive/10 transition">
                    <svg class="w-8 h-8 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-xl text-gray-800 mb-2">Calidad Accesible</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Moda con buenos estándares, precios justos y una experiencia de compra cómoda.</p>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-cream rounded-full flex items-center justify-center mx-auto mb-5 group-hover:bg-olive/10 transition">
                    <svg class="w-8 h-8 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-xl text-gray-800 mb-2">La Cercanía</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Un trato amable, honesto y cercano, donde nuestros clientes son parte de nuestra comunidad.</p>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-cream rounded-full flex items-center justify-center mx-auto mb-5 group-hover:bg-olive/10 transition">
                    <svg class="w-8 h-8 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-xl text-gray-800 mb-2">Estilo Inclusivo</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Prendas pensadas para distintos gustos, estilos y personalidades, sin etiquetas ni estereotipos.</p>
            </div>
        </div>
    </div>

    <!-- What We Offer -->
    <div class="bg-cream p-10 md:p-16 mb-20">
        <div class="text-center mb-10">
            <p class="text-olive text-sm tracking-[0.2em] uppercase mb-3">Nuestros Servicios</p>
            <h2 class="font-serif text-4xl text-gray-800">¿Qué encontrarás con nosotros?</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-olive rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif text-lg text-gray-800 mb-1">Moda Actual</h3>
                    <p class="text-gray-600 text-sm">Ropa, accesorios y complementos para que renueves tu estilo.</p>
                </div>
            </div>
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-olive rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif text-lg text-gray-800 mb-1">Variedad para Diferentes Ocasiones</h3>
                    <p class="text-gray-600 text-sm">Prendas para el día a día, salidas especiales o eventos.</p>
                </div>
            </div>
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-olive rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif text-lg text-gray-800 mb-1">Atención Personalizada</h3>
                    <p class="text-gray-600 text-sm">Si no estás seguro de qué elegir, te ayudamos a encontrar lo que mejor va contigo.</p>
                </div>
            </div>
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-olive rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif text-lg text-gray-800 mb-1">Pasión por lo Local</h3>
                    <p class="text-gray-600 text-sm">Somos parte de Ocaña, una tienda hecha con identidad local, comprometida con la comunidad.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Commitment -->
    <div class="text-center mb-20">
        <p class="text-olive text-sm tracking-[0.2em] uppercase mb-3">Nuestra Promesa</p>
        <h2 class="font-serif text-4xl text-gray-800 mb-6">Nuestro Compromiso Contigo</h2>
        <p class="text-gray-600 max-w-3xl mx-auto text-lg leading-relaxed">
            Queremos que cada cliente que entre a Afroditta salga sintiéndose confiado, feliz y con prendas que le representen. 
            Tu satisfacción es nuestra prioridad — si algo no te convence, trabajamos contigo para solucionarlo.
        </p>
    </div>

    <!-- Contact & Location -->
    <div id="contacto" class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-16">
        <!-- Contact Info -->
        <div class="bg-white p-10">
            <p class="text-olive text-sm tracking-[0.2em] uppercase mb-3">Comunícate</p>
            <h2 class="font-serif text-3xl text-gray-800 mb-8">Contáctanos</h2>
            
            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-cream rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-800 mb-1">Dirección</h3>
                        <p class="text-gray-600 text-sm">Carrera 13 No. 8-18 Dulce Nombre, diagonal a la Guaquita</p>
                        <p class="text-gray-600 text-sm">Ocaña, Colombia</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-cream rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-800 mb-1">Teléfono / Celular</h3>
                        <p class="text-gray-600 text-sm">315 8621942</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-cream rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-olive" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-800 mb-1">WhatsApp</h3>
                        <a href="https://wa.me/573158621942" target="_blank" class="text-olive hover:text-olive-dark font-medium text-sm">
                            +57 315 8621942
                        </a>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="pt-6 border-t border-gray-100">
                    <h3 class="font-medium text-gray-800 mb-4">Síguenos en Redes Sociales</h3>
                    <div class="flex gap-3">
                        <a href="https://www.facebook.com/Afroditta99?locale=es_LA" target="_blank" 
                           class="w-10 h-10 border border-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:border-olive hover:text-olive transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/afrodittaocana/" target="_blank" 
                           class="w-10 h-10 border border-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:border-olive hover:text-olive transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="bg-white overflow-hidden">
            <div class="p-10 pb-4">
                <p class="text-olive text-sm tracking-[0.2em] uppercase mb-3">Encuéntranos</p>
                <h2 class="font-serif text-3xl text-gray-800">Nuestra Ubicación</h2>
            </div>
            <div class="px-10 pb-10">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d246.79145169394994!2d-73.35579929754293!3d8.236579345389147!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e677b3f5ad1e01f%3A0x454cf9a2788cffae!2sAfroditta!5e0!3m2!1ses!2sco!4v1765341060637!5m2!1ses!2sco" 
                    width="100%" 
                    height="350" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="bg-olive p-10 md:p-16 text-white text-center">
        <h2 class="font-serif text-4xl mb-4">Te invitamos a conocernos</h2>
        <p class="text-white/80 mb-8 max-w-2xl mx-auto leading-relaxed">
            Explora nuestras colecciones, síguenos en redes sociales y acompáñanos en este proyecto de moda con alma local. 
            Afroditta no es solo una tienda: es un espacio para que te expreses, te reinventes y te sientas auténtico.
        </p>
        <a href="{{ route('shop.index') }}" class="inline-block bg-white text-olive px-8 py-4 font-medium tracking-wide hover:bg-cream transition">
            Explorar Tienda
        </a>
    </div>
</div>
@endsection
