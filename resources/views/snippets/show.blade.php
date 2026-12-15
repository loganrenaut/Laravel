<x-layout :title="$snippet->name . ' · SCHÜT'">
    <div class="flex flex-1 flex-col">
        <div>
            <x-nav-link :href="route('snippets.index')">← Retour aux snippets</x-nav-link>
        </div>

        <section class="mt-10 border-b-4 border-schut-blue pb-8">
            <p class="text-xs font-bold uppercase tracking-[0.35em] text-white/50">Snippet</p>
            <h1 class="mt-3 text-4xl font-extrabold uppercase tracking-wider sm:text-5xl">{{ $snippet->name }}</h1>
            <p class="mt-6 max-w-3xl text-base leading-relaxed text-white/70">{{ $snippet->description }}</p>
        </section>

        <section class="mt-10">
            <div class="border-4 border-schut-blue bg-black">
                <div class="flex items-center justify-between border-b-4 border-schut-blue px-4 py-2">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-white/60">Code</p>
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-white/40">GDScript</p>
                </div>
                <pre class="overflow-x-auto p-6 text-sm leading-relaxed text-white/90"><code>{{ $snippet->code_snippet }}</code></pre>
            </div>
        </section>
    </div>
</x-layout>
