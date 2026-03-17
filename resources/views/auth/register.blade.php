<x-guest-layout>
    <div class="bg-white/10 dark:bg-gray-900/40 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-white/20 ring-1 ring-white/10">
        
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white tracking-tight">Crea tu cuenta</h2>
            <p class="text-slate-400 text-sm mt-1">Únete a nuestra comunidad en segundos.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div class="group">
                <x-input-label for="name" :value="__('Nombre Completo')" class="text-xs font-semibold uppercase tracking-wider text-indigo-400 mb-1 ml-1" />
                <div class="relative">
                    <x-text-input id="name" 
                        class="block w-full bg-white/5 border-white/10 focus:border-indigo-500 focus:ring-indigo-500/50 rounded-xl transition-all duration-300 placeholder:text-slate-600 text-white" 
                        type="text" name="name" :value="old('name')" required autofocus placeholder="John Doe" />
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs" />
            </div>

            <div class="group">
                <x-input-label for="email" :value="__('Correo Electrónico')" class="text-xs font-semibold uppercase tracking-wider text-indigo-400 mb-1 ml-1" />
                <x-text-input id="email" 
                    class="block w-full bg-white/5 border-white/10 focus:border-indigo-500 focus:ring-indigo-500/50 rounded-xl transition-all duration-300 placeholder:text-slate-600 text-white" 
                    type="email" name="email" :value="old('email')" required placeholder="tu@email.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="group">
                    <x-input-label for="password" :value="__('Contraseña')" class="text-xs font-semibold uppercase tracking-wider text-indigo-400 mb-1 ml-1" />
                    <x-text-input id="password" 
                        class="block w-full bg-white/5 border-white/10 focus:border-indigo-500 focus:ring-indigo-500/50 rounded-xl transition-all duration-300 text-white"
                        type="password" name="password" required />
                </div>

                <div class="group">
                    <x-input-label for="password_confirmation" :value="__('Confirmar')" class="text-xs font-semibold uppercase tracking-wider text-indigo-400 mb-1 ml-1" />
                    <x-text-input id="password_confirmation" 
                        class="block w-full bg-white/5 border-white/10 focus:border-indigo-500 focus:ring-indigo-500/50 rounded-xl transition-all duration-300 text-white"
                        type="password" name="password_confirmation" required />
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs" />

            <div class="flex flex-col space-y-4 pt-2">
                <button type="submit" class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/30 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98]">
                    {{ __('Crear cuenta ahora') }}
                </button>

                <div class="relative flex py-2 items-center">
                    <div class="flex-grow border-t border-white/10"></div>
                    <span class="flex-shrink mx-4 text-slate-500 text-xs uppercase tracking-widest font-medium">O también</span>
                    <div class="flex-grow border-t border-white/10"></div>
                </div>

                <a class="text-center text-sm text-slate-400 hover:text-white transition-colors duration-200" href="{{ route('login') }}">
                    {{ __('¿Ya tienes cuenta? Inicia sesión') }}
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>