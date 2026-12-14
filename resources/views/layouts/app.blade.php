<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#2a0518">

        <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name', 'Magicor') }}</title>

        <link rel="icon" type="image/png" href="/images/magicor-logo-small.png">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,800i|orbitron:700,800&display=swap" rel="stylesheet" />

        <x-intro-gate />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        {{-- Logo colors: red, purple, gold --}}
        <style>
            body.magic-app {
                background: radial-gradient(120% 60% at 0% 0%, #7a0b22 0%, transparent 60%),
                            radial-gradient(120% 70% at 100% 40%, #3d0a73 0%, transparent 65%),
                            #17031a !important;
                background-attachment: fixed !important;
            }
            /* wrappers do not change the layout, they only let us style the header and menu */
            .mg-header, .mg-nav { display: contents; }
            .mg-header > * {
                background: linear-gradient(90deg, rgba(74,7,30,.95), rgba(43,7,72,.95)) !important;
                border-bottom: 1px solid rgba(255,201,51,.35) !important;
            }
            .mg-nav > nav, .mg-nav > div {
                background: linear-gradient(180deg, rgba(66,9,43,.98), rgba(22,3,32,.99)) !important;
                border-top: 1.5px solid rgba(255,201,51,.6) !important;
                border-radius: 22px 22px 0 0;
                box-shadow: 0 -8px 26px rgba(0,0,0,.45) !important;
            }
            /* equal tabs, one-line labels */
            .mg-nav :has(> a) { display: grid !important; grid-auto-flow: column; grid-auto-columns: minmax(0,1fr); gap: 4px; align-items: stretch; }
            .mg-nav a, .mg-nav button {
                display: flex !important; flex-direction: column; align-items: center; justify-content: center; gap: 4px;
                min-width: 0; height: 60px; margin: 0 !important; padding: 4px 2px !important; transform: none !important;
                border: 1px solid transparent; border-radius: 16px; background: transparent;
                font-size: 11px !important; font-weight: 600; line-height: 1.1; white-space: nowrap; color: #e9d5e4;
                transition: background .2s, color .2s;
            }
            .mg-nav svg { width: 22px !important; height: 22px !important; flex: none; }
            .mg-nav a:active, .mg-nav button:active { background: rgba(255,255,255,.1); }
            .mg-nav [aria-current="page"] {
                background: linear-gradient(165deg, #e11d36, #6d1594) !important;
                border-color: #ffd45a !important;
                color: #ffe27a !important;
                box-shadow: 0 0 16px rgba(255,201,51,.45), inset 0 1px 0 rgba(255,255,255,.25);
            }
            /* short activation card */
            .mg-join > * { margin: 0 !important; padding: 12px 14px !important; min-height: 0 !important; border-radius: 16px !important; }
            .mg-join h2, .mg-join h3 { margin: 0 !important; font-size: 15px !important; line-height: 1.3; }
            .mg-join p { margin: 4px 0 0 !important; font-size: 12px !important; line-height: 1.4 !important; }
            .mg-join form { margin: 0 !important; }
            .mg-join button, .mg-join a { width: 100%; justify-content: center; margin-top: 10px !important; min-height: 40px !important; padding: 8px 14px !important; font-size: 13px !important; border-radius: 12px !important; }
        </style>
    </head>
    <body class="magic-app magic-sky logo-theme castle-theme {{ auth()->user()->isSuperAdmin() ? '' : 'member-panel' }} {{ request()->routeIs('admin.dashboard') ? 'has-castle' : '' }} font-sans antialiased">
        <x-magic-background />

        <div class="min-h-screen lg:flex">
            @include('layouts.sidebar')

            {{-- Dark overlay behind the sidebar on small screens --}}
            <div data-sidebar-overlay class="fixed inset-0 z-30 hidden bg-black/60 lg:hidden"></div>

            <div class="flex min-w-0 flex-1 flex-col overflow-x-clip max-md:pb-[calc(6rem+env(safe-area-inset-bottom))]">
                <div class="mg-header"><x-mobile-header /></div>
                @include('layouts.navigation')

                {{-- The simulation notice is in the footer for everybody (members since 2026-12-05); every page must say it somewhere. --}}

                @isset($header)
                    <header class="px-4 pt-7 sm:px-6 lg:px-8 [&_h1]:font-orbitron [&_h1]:font-bold [&_h1]:tracking-wide">
                        {{ $header }}
                    </header>
                @endisset

                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    <x-flash-messages />

                    {{ $slot }}
                </main>

                <footer class="flex flex-wrap items-center justify-center gap-x-5 gap-y-1 border-t border-white/10 px-4 py-5 text-center text-xs text-mist-300 sm:px-6 lg:px-8">
                    <span>&copy; {{ date('Y') }} {{ config('app.name', 'Magicor') }}</span>
                    <button type="button" data-intro-replay class="font-semibold text-gold-300 hover:underline">{{ __('Replay intro') }}</button>
                </footer>
            </div>
        </div>

        <div class="mg-nav"><x-bottom-nav /></div>
        <x-copy-toast />

        <x-magic-intro />

        {{-- Brush typing effect on the header name --}}
        <style>
            .mg-brush { display: inline-flex; }
            .mg-brush span {
                display: inline-block; padding: 0 .5px;
                background: linear-gradient(160deg, #fff6bf 10%, #ffc933 50%, #ff8a1f 90%);
                -webkit-background-clip: text; background-clip: text; color: transparent;
                animation: mg-paint 6s ease-out infinite both; animation-delay: calc(var(--i) * .18s);
            }
            @keyframes mg-paint {
                0%       { clip-path: inset(0 100% 0 0); opacity: 0; transform: translateY(3px) skewX(-14deg) scale(1.15); filter: drop-shadow(0 0 10px #fff3a0); }
                7%       { clip-path: inset(0 0 0 0); opacity: 1; transform: none; filter: drop-shadow(0 0 9px #ffc933); }
                14%, 88% { clip-path: inset(0 0 0 0); opacity: 1; transform: none; filter: drop-shadow(0 0 2px rgba(255,201,51,.5)); }
                96%, 100% { clip-path: inset(0 0 0 0); opacity: 0; transform: none; filter: none; }
            }
            @media (prefers-reduced-motion: reduce) { .mg-brush span { animation: none; } }
        </style>
        <script>
            (() => {
                const name = [...document.querySelectorAll('.mg-header *')]
                    .reverse()
                    .find((el) => /^magicor[e]?$/i.test(el.textContent.trim()));
                if (! name) return;

                const text = name.textContent.trim().toUpperCase();
                const brush = document.createElement('span');
                brush.className = 'mg-brush';
                brush.setAttribute('role', 'img');
                brush.setAttribute('aria-label', text);
                [...text].forEach((letter, i) => {
                    const span = document.createElement('span');
                    span.textContent = letter;
                    span.style.setProperty('--i', i);
                    span.setAttribute('aria-hidden', 'true');
                    brush.append(span);
                });
                name.replaceChildren(brush);
            })();
        </script>

        {{-- Livewire brings Alpine, also on pages without a Livewire component --}}
        @livewireScripts
    </body>
</html>