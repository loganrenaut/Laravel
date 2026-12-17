@props(['active' => false])

<a
    {{ $attributes->class([
        'inline-flex min-w-32 items-center justify-center border-4 border-schut-blue bg-black px-4 py-2 text-center text-sm font-bold uppercase tracking-widest text-white transition-colors duration-150',
        'bg-schut-blue' => $active,
        'hover:bg-schut-blue' => ! $active,
    ]) }}
>
    {{ $slot }}
</a>
