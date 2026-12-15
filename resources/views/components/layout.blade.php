@props(['title' => 'SCHÜT'])

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=oxanium:400,500,600,700,800" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @fluxAppearance
</head>

<body class="flex min-h-screen flex-col bg-black font-sans text-white antialiased">
    <header class="sticky top-0 z-20 border-b-4 border-schut-blue bg-black" x-data="{ open: false }"
        x-on:click.outside="open = false">
        <nav class="mx-auto grid max-w-6xl grid-cols-[1fr_auto_1fr] items-center gap-4 px-6 py-4">
            <div class="hidden items-center justify-end gap-3 md:flex">
                <x-nav-link :href="route('snippets.index')" :active="request()->routeIs('snippets.*')">
                    Snippets
                </x-nav-link>
                <x-nav-link :href="route('wall.index')" :active="request()->routeIs('wall.*')">
                    Wall
                </x-nav-link>
            </div>

            <a href="{{ route('home') }}" class="flex items-center justify-center text-white"
                aria-label="Accueil SCHÜT">
                <span
                    class="flex size-14 items-center justify-center border-4 border-schut-blue bg-black text-2xl font-extrabold leading-none">S</span>
            </a>

            <div class="flex items-center justify-end gap-3 md:justify-start">
                <div class="hidden items-center gap-3 md:flex">
                    <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                        À propos
                    </x-nav-link>
                    <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                        Contact
                    </x-nav-link>
                </div>

                <button type="button"
                    class="border-4 border-schut-blue px-3 py-1.5 text-xl leading-none text-white transition-colors hover:bg-schut-blue md:hidden"
                    x-on:click="open = ! open" x-bind:aria-expanded="open" aria-label="Ouvrir le menu">
                    <span x-show="! open">☰</span>
                    <span x-show="open" x-cloak>✕</span>
                </button>
            </div>
        </nav>

        <div class="flex flex-col gap-3 border-t-4 border-schut-blue bg-black px-6 py-4 md:hidden" x-show="open"
            x-transition x-cloak>
            <x-nav-link class="w-full" :href="route('snippets.index')" :active="request()->routeIs('snippets.*')">
                Snippets
            </x-nav-link>
            <x-nav-link class="w-full" :href="route('wall.index')" :active="request()->routeIs('wall.*')">
                Wall
            </x-nav-link>
            <x-nav-link class="w-full" :href="route('about')" :active="request()->routeIs('about')">
                À propos
            </x-nav-link>
            <x-nav-link class="w-full" :href="route('contact')" :active="request()->routeIs('contact')">
                Contact
            </x-nav-link>
        </div>
    </header>

    <main class="mx-auto flex w-full max-w-6xl flex-1 flex-col px-6 py-12 sm:py-16">
        {{ $slot }}
    </main>

    <footer class="border-t-4 border-schut-blue bg-black">
        <div
            class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-5 text-sm text-white/60">
            <p>&copy; {{ date('Y') }} SCHÜT — Fait par {{ config('schuts.owner_firstname') }}
                {{ config('schuts.owner_lastname') }}</p>
        </div>
    </footer>

    @livewireScripts
    @fluxScripts
</body>

</html>
