<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Actualités
Route::get('/actualites', [HomeController::class, 'articles'])->name('articles.index');
Route::get('/actualites/{article:slug}', [HomeController::class, 'articleShow'])->name('articles.show');

// Projets
Route::get('/projets', [HomeController::class, 'projets'])->name('projets.index');
Route::get('/projets/{projet:slug}', [HomeController::class, 'projetShow'])->name('projets.show');

// Institution
Route::get('/institution', [HomeController::class, 'institution'])->name('institution');
Route::get('/membres/{membre:slug}', [HomeController::class, 'membreShow'])->name('membres.show');

// Documents
Route::get('/documents', [HomeController::class, 'documents'])->name('documents.index');
Route::get('/documents/{document:slug}/telecharger', [HomeController::class, 'documentDownload'])->name('documents.download');

// Marchés publics
Route::get('/marches-publics', [HomeController::class, 'marches'])->name('marches.index');
Route::get('/marches-publics/{marche:slug}', [HomeController::class, 'marcheShow'])->name('marches.show');
Route::get('/marches-publics/{marche:slug}/telecharger', [HomeController::class, 'marcheDownload'])->name('marches.download');

// Événements
Route::get('/evenements', [HomeController::class, 'evenements'])->name('evenements.index');
Route::get('/evenements/{evenement:slug}', [HomeController::class, 'evenementShow'])->name('evenements.show');

// Contact
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactStore'])->name('contact.store');

// Pages statiques (doit être en dernier pour éviter les conflits)
Route::get('/{slug}', [HomeController::class, 'page'])->name('page')->where('slug', '^(?!admin|livewire|filament).*$');
