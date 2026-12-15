<?php

use App\Models\Code;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/snippets', function () {
    $snippets = Code::all();

    return view('snippets.index', compact('snippets'));
})->name('snippets.index');

Route::get('/wall', function () {
    return view('wall.index');
})->name('wall.index');

Route::get('/a-propos', function () {
    $faqs = [
        [
            'question' => "Qu'est-ce qui vous a motivé à créer ce jeu ?",
            'answer' => 'Réponse de Hugo Lucas à venir.',
        ],
        [
            'question' => 'Quels défis avez-vous rencontrés pendant le développement ?',
            'answer' => 'Réponse de Hugo Lucas à venir.',
        ],
        [
            'question' => 'Quels conseils donneriez-vous aux personnes qui développent leur propre jeu ?',
            'answer' => 'Réponse de Hugo Lucas à venir.',
        ],
    ];

    return view('about', [
        'faqs' => $faqs,
        'owner_firstname' => config('schuts.owner_firstname'),
    ]);
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/{snippetUrl}', function (string $snippetUrl) {
    $snippet = Code::where('url', '/' . $snippetUrl)->first();

    if (! $snippet) {
        abort(404);
    }

    return view('snippets.show', compact('snippet'));
})->where('snippetUrl', '[a-zA-Z0-9-]+')->name('snippets.show');
