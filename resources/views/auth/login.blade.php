<x-guest-layout>
    <div class="bg-white/10 dark:bg-gray-900/40 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-white/20 ring-1 ring-white/10 transition-all duration-500 hover:shadow-indigo-500/10">
        
        <div class="mb-8 text-center sm:text-left">
            <h2 class="text-3xl font-extrabold text-white tracking-tight leading-tight">
                ¡Hola de nuevo!
            </h2>
            <p class="mt-2 text-sm text-slate-400 font-medium">
                Qué bueno verte. Ingresa tus datos para entrar.
            </p>
        </div>

        <x-auth-session-status class="mb-4 p-3 bg-indigo-500/20 border border-indigo-500/30 rounded-xl text-indigo-300 text-sm" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div class="group relative">
                <x-input-label for="email" :value="__('Correo Electrónico')" class="text-xs font-semibold uppercase tracking-wider text-indigo-400 mb-1 ml-1" />
                <div class="relative">
                    <x-text-input id="email" 
                        class="block w-full bg-white/5 border-white/10 focus:border-indigo-500 focus:ring-indigo-500/50 rounded-xl transition-all duration-300 placeholder:text-slate-600 text-white py-3" 
                        type="email" name="email" :value="old('email')" required autofocus 
                        placeholder="tu@ejemplo.com" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
            </div>

            <div class="group relative">
                <div class="flex items-center justify-between mb-1 ml-1">
                    <x-input-label for="password" :value="__('Contraseña')" class="text-xs font-semibold uppercase tracking-wider text-indigo-400" />
                </div>
                <div class="relative">
                    <x-text-input id="password" 
                        class="block w-full bg-white/5 border-white/10 focus:border-indigo-500 focus:ring-indigo-500/50 rounded-xl transition-all duration-300 text-white py-3"
                        type="password" name="password" required 
                        placeholder="••••••••" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
            </div>

            <div class="flex items-center justify-between mt-2">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox" class="rounded-md bg-white/10 border-white/20 text-indigo-600 shadow-sm focus:ring-indigo-500/50 cursor-pointer transition-all" name="remember">
                    <span class="ms-2 text-sm text-slate-400 group-hover:text-slate-200 transition-colors">{{ __('Recordarme') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition-all underline-offset-4 hover:underline" href="{{ route('password.request') }}">
                        ¿Olvidaste tu clave?
                    </a>
                @endif
            </div>

            <div class="pt-2">
                <button type="submit" class="group relative w-full flex justify-center py-3.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/30 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98]">
                    <span class="absolute left-4 inset-y-0 flex items-center transition-transform group-hover:translate-x-1">
                        <svg class="h-5 w-5 text-indigo-300/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14" />
                        </svg>
                    </span>
                    {{ __('Entrar al Sistema') }}
                </button>
            </div>

            <div class="text-center mt-6">
                <p class="text-sm text-slate-500">
                    ¿No tienes cuenta aún? 
                    <a href="{{ route('register') }}" class="font-bold text-white hover:text-indigo-400 transition-colors underline-offset-4 hover:underline">
                        Crea una aquí
                    </a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>