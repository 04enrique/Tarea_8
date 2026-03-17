<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tarea 8 - {{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100">
        
        <div class="min-h-screen flex flex-col items-center justify-center p-6">
            
            <div class="max-w-2xl w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xl rounded-3xl overflow-hidden transition-all duration-300 hover:shadow-indigo-500/10">
                
                <div class="bg-indigo-600 p-8 text-white text-center">
                    <div class="flex justify-center mb-4">
                        <x-application-logo class="w-16 h-16 fill-current text-white/90" />
                    </div>
                    <h1 class="text-3xl font-bold tracking-tight uppercase">Tarea N° 8</h1>
                    <p class="text-indigo-100 mt-2 font-medium italic">Desarrollo de Aplicaciones Web</p>
                </div>

                <div class="p-8">
                    <div class="space-y-6">
                        <section>
                            <h2 class="text-sm font-bold text-indigo-500 uppercase tracking-widest mb-3">Información del Estudiante</h2>
                            <div class="grid grid-cols-2 gap-4 text-sm bg-slate-50 dark:bg-slate-800/50 p-4 rounded-2xl border border-slate-100 dark:border-slate-800">
                                <div>
                                    <p class="text-slate-500">Nombre:</p>
                                    <p class="font-semibold text-slate-800 dark:text-slate-200 uppercase">Jose Enrique Romero Miranda</p>
                                </div>
                                <div>
                                    <p class="text-slate-500">Materia:</p>
                                    <p class="font-semibold text-slate-800 dark:text-slate-200">Tecnologia Web I</p>
                                </div>
                            </div>
                        </section>


                        <div class="pt-6 flex flex-col sm:flex-row gap-4">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="flex-1 text-center py-3 px-6 bg-slate-800 dark:bg-indigo-600 hover:bg-slate-700 text-white font-bold rounded-xl transition shadow-lg">
                                        Ir al Panel de Control
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="flex-1 text-center py-3 px-6 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl transition shadow-lg shadow-indigo-500/20">
                                        Iniciar Sesión
                                    </a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="flex-1 text-center py-3 px-6 bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-900/50 font-bold rounded-xl hover:bg-indigo-50 transition">
                                            Registrarse
                                        </a>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <footer class="mt-8 text-center">
                <p class="text-slate-400 text-xs font-medium uppercase tracking-tighter">
                    © {{ date('Y') }} - Universidad Privada Cumbre.
                </p>
            </footer>

        </div>
    </body>
</html>