<x-guest-layout>
    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="font-serif text-4xl text-[#EA4492] mb-2">Crear Cuenta</h2>
        <p class="text-gray-500 text-sm uppercase tracking-widest">Únete a nuestra comunidad</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label for="name" class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide">Nombre Completo</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="block w-full px-4 py-3 border-2 border-[#FF9CDA] rounded-lg focus:ring-0 focus:border-[#EA4492] transition-all bg-white text-gray-800"
                   placeholder="Tu nombre">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide">Correo Electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="block w-full px-4 py-3 border-2 border-[#FF9CDA] rounded-lg focus:ring-0 focus:border-[#EA4492] transition-all bg-white text-gray-800"
                   placeholder="tu@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="block w-full px-4 py-3 border-2 border-[#FF9CDA] rounded-lg focus:ring-0 focus:border-[#EA4492] transition-all bg-white text-gray-800"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide">Confirmar Contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="block w-full px-4 py-3 border-2 border-[#FF9CDA] rounded-lg focus:ring-0 focus:border-[#EA4492] transition-all bg-white text-gray-800"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full bg-[#FF9CDA] text-white py-4 px-4 rounded-full font-medium uppercase tracking-widest hover:bg-[#EA4492] transition-all duration-300">
            Crear Mi Cuenta
        </button>

        <!-- Login Link -->
        <div class="mt-6 text-center">
            <p class="text-gray-500 text-sm">
                ¿Ya tienes una cuenta?
                <a href="{{ route('login') }}" class="text-[#EA4492] hover:text-[#004E9A] font-semibold transition">
                    Inicia sesión
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
