<x-layout title="Snippets · SCHÜT">
    <section class="text-center">
        <p class="text-xs font-bold uppercase tracking-[0.35em] text-white/50">Snippets</p>
        <h1 class="mt-3 text-4xl font-extrabold uppercase tracking-wider sm:text-5xl">Extraits de code</h1>
    </section>

    <section class="mx-auto mt-12 flex max-w-4xl flex-wrap justify-center gap-6">
        @forelse ($snippets as $snippet)
            <a href="{{ $snippet->url }}"
                class="flex w-full flex-col border-4 border-schut-blue bg-black p-6 transition-colors hover:bg-schut-blue md:w-[calc(33.333%-1rem)]">
                <h2 class="text-lg font-bold uppercase tracking-wider">{{ $snippet->name }}</h2>
                <p class="mt-3 flex-1 text-sm leading-relaxed text-white/70">
                    {{ \Illuminate\Support\Str::limit($snippet->description, 140) }}
                </p>
                <span class="mt-5 text-sm font-bold uppercase tracking-widest text-white">
                    Voir le snippet →
                </span>
            </a>
        @empty
            <p class="w-full border-4 border-schut-blue p-10 text-center text-white/70">
                Aucun snippet pour le moment.
            </p>
        @endforelse
    </section>
</x-layout>
