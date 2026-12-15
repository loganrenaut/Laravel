<x-layout title="Accueil · SCHÜT">
    <section class="flex flex-1 flex-col items-center justify-center py-16 text-center">
        <h1 class="title-tilt select-none pl-[0.12em] text-7xl font-extrabold uppercase tracking-[0.12em] text-white drop-shadow-[0_0_30px_rgba(36,36,255,0.45)] sm:text-8xl md:text-9xl">
            SCHÜT
        </h1>
        <p class="mt-10 max-w-xl text-base leading-relaxed text-white/70 sm:text-lg">
            Un twin-stick shooter fait dans Game Maker Studio 2. Je viens de commencer les cours de programmation et je
            voulais faire un truc cool avec ce que j'ai appris !
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <x-nav-link :href="route('snippets.index')">Voir les snippets</x-nav-link>
            <x-nav-link :href="route('about')">À propos du jeu</x-nav-link>
        </div>
    </section>
</x-layout>
