<x-layout title="À propos · SCHÜT">
    <section>
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.35em] text-white/50">À propos</p>
            <h1 class="mt-3 text-4xl font-extrabold uppercase tracking-wider sm:text-5xl">
                SCHÜT, le prédécesseur de SCHÜTLUT
            </h1>

            <div class="mt-8 max-w-2xl space-y-5 text-base leading-relaxed text-white/70 sm:text-lg">
                <p>
                    SCHÜTLUT a vu le jour en fin 2025 ; il est venu de la volonté de faire une suite à un jeu que j'avais
                    fait quelques mois avant, nommé SCHÜT. Il s'agit d'un shooter en vue du dessus très classique fait sur
                    Game Maker, que j'avais surtout fait pour me donner quelque chose à faire durant ma période de bascule
                    d'alternance à Initiale de Janvier à l'ESGI.
                </p>
                <p>
                    Le jeu est très simple ; vous contrôlez un petit vaisseau et vous avez 10 minutes pour survivre. Vous
                    pouvez y jouer en ligne
                    <a href="https://dwimepon.itch.io/sht" target="_blank" rel="noopener"
                        class="font-semibold text-white underline decoration-schut-blue decoration-4 underline-offset-4 transition-colors hover:text-schut-blue">ici</a>.
                </p>
                <p>
                    Après avoir fait SCHÜT, j'ai eu envie de faire une version plus complexe et inspirée des ARPGs que je me
                    faisais actuellement : Diablo 2 et Path of Exile, entre autres. J'ai donc commencé à créer un moteur qui
                    supporterait des armes modulables et customisables (dans SCHÜT, l'arme devient meilleure de manière
                    complètement linéaire).
                </p>
                <p>
                    Vous pouvez avoir plus de détails sur la page qui décrit le game design du jeu.
                </p>
            </div>

            <div class="mt-8 flex flex-wrap gap-4">
                <x-nav-link :href="route('contact')">Nous contacter</x-nav-link>
                <x-nav-link :href="route('snippets.index')">Voir les snippets</x-nav-link>
            </div>
        </div>
    </section>

    <section class="mt-16 border-t-4 border-schut-blue pt-10">
        <h2 class="text-2xl font-extrabold uppercase tracking-wider">Questions pour {{ $owner_firstname }}</h2>

        <div class="mt-6 divide-y-4 divide-schut-blue border-4 border-schut-blue">
            @foreach ($faqs as $faq)
                <div x-data="{ open: false }">
                    <button type="button"
                        class="flex w-full items-center justify-between gap-4 px-6 py-4 text-left text-base font-semibold text-white transition-colors hover:bg-schut-blue"
                        x-on:click="open = ! open">
                        <span>{{ $faq['question'] }}</span>
                        <span class="text-2xl leading-none" x-text="open ? '−' : '+'"></span>
                    </button>
                    <div class="px-6 pb-5 text-sm leading-relaxed text-white/70 sm:text-base" x-show="open" x-transition
                        x-cloak>
                        {{ $faq['answer'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layout>
