<x-layout title="Contact · SCHÜT">
    <section class="text-center">
        <p class="text-xs font-bold uppercase tracking-[0.35em] text-white/50">Contact</p>
        <h1 class="mt-3 text-4xl font-extrabold uppercase tracking-wider sm:text-5xl">Travaillons ensemble</h1>
        <p class="mx-auto mt-4 max-w-2xl text-white/70">
            Une question, ou une suggestion ? Écrivez-nous.
        </p>
    </section>

    <div class="mt-12 grid gap-8 md:grid-cols-[2fr_3fr]">
        <div class="space-y-4">
            <div class="border-4 border-schut-blue bg-black p-6">
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-white/50">E-mail</p>
                <div class="mt-3 space-y-1">
                    <a href="mailto:renaut@skolae.fr"
                        class="block font-semibold text-white transition-colors hover:text-schut-blue">renaut@skolae.fr</a>
                    <a href="mailto:lucas@skolae.fr"
                        class="block font-semibold text-white transition-colors hover:text-schut-blue">lucas@skolae.fr</a>
                    <a href="mailto:lao@skolae.fr"
                        class="block font-semibold text-white transition-colors hover:text-schut-blue">a.lao@myskolae.fr</a>
                </div>
            </div>

            <div class="border-4 border-schut-blue bg-black p-6">
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-white/50">Localisation</p>
                <p class="mt-1 font-semibold text-white">Paris, France</p>
            </div>
        </div>

        <form action="#" class="space-y-5 border-4 border-schut-blue bg-black p-6">
            <div>
                <label for="name"
                    class="block text-xs font-bold uppercase tracking-widest text-white/70">Nom</label>
                <input id="name" name="name" type="text"
                    class="mt-2 w-full border-4 border-schut-blue bg-black px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-white">
            </div>
            <div>
                <label for="email"
                    class="block text-xs font-bold uppercase tracking-widest text-white/70">E-mail</label>
                <input id="email" name="email" type="email"
                    class="mt-2 w-full border-4 border-schut-blue bg-black px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-white">
            </div>
            <div>
                <label for="message"
                    class="block text-xs font-bold uppercase tracking-widest text-white/70">Message</label>
                <textarea id="message" name="message" rows="4"
                    class="mt-2 w-full border-4 border-schut-blue bg-black px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-white"></textarea>
            </div>
            <button type="button"
                class="w-full border-4 border-schut-blue bg-black px-5 py-3 text-sm font-bold uppercase tracking-widest text-white transition-colors hover:bg-schut-blue">
                Envoyer
            </button>
        </form>
    </div>
</x-layout>
