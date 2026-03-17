<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://rsms.me/">
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }
            
            .bg-mesh {
                background-color: #0f172a;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.15) 0px, transparent 50%),
                    radial-gradient(at 100% 0%, rgba(192, 38, 211, 0.15) 0px, transparent 50%),
                    radial-gradient(at 100% 100%, rgba(59, 130, 246, 0.15) 0px, transparent 50%),
                    radial-gradient(at 0% 100%, rgba(147, 51, 234, 0.15) 0px, transparent 50%);
            }

            /* Animación de entrada suave para el contenido */
            .fade-in-up {
                animation: fadeInUp 0.6s ease-out forwards;
            }

            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body class="antialiased text-slate-200 bg-mesh overflow-x-hidden">
        <div class="min-h-screen relative flex flex-col justify-center items-center py-12 px-4">
            
            <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-indigo-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-blob animation-delay-4000"></div>

            <div class="relative z-10 mb-10 transition-all duration-500 hover:scale-110 fade-in-up" style="animation-delay: 0.1s">
                <a href="/" class="flex flex-col items-center gap-2 group">
                    <div class="p-4 bg-white/5 backdrop-blur-lg rounded-2xl border border-white/10 shadow-2xl group-hover:border-indigo-500/50 transition-colors">
                        <x-application-logo class="w-12 h-12 fill-current text-indigo-400" />
                    </div>
                    <span class="text-xl font-bold tracking-tight text-white mt-2">{{ config('app.name') }}</span>
                </a>
            </div>

            <div class="relative z-10 w-full sm:max-w-[440px] fade-in-up" style="animation-delay: 0.2s">
                {{ $slot }}
            </div>

            <footer class="relative z-10 mt-16 text-center fade-in-up" style="animation-delay: 0.4s">
                <p class="text-slate-500 text-sm font-medium tracking-wide">
                    &copy; {{ date('Y') }} <span class="text-slate-400">{{ config('app.name') }}</span>. 
                
                </p>
            </footer>
        </div>
    </body>
</html>