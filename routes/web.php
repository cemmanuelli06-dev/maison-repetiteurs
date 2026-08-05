<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;


Route::get('/', [PageController::class, 'accueil']);

Route::get('/a-propos', [PageController::class, 'apropos']);

Route::get('/services', [PageController::class, 'services']);

Route::get('/contact', [PageController::class, 'contact']);

Route::get('/repetiteurs', [PageController::class, 'repetiteurs']);

Route::get('/mathematiques', [PageController::class, 'mathematiques']);

Route::get('/francais', [PageController::class, 'francais']);

Route::get('/anglais', [PageController::class, 'anglais']);

Route::get('/physique-chimie', [PageController::class, 'physiqueChimie']);

Route::get('/svt', [PageController::class, 'svt']);

Route::get('/histoire-geographie', [PageController::class, 'histoireGeographie']);

Route::get('/philosophie', [PageController::class, 'philosophie']);

Route::get('/alphabetisation', [PageController::class, 'alphabetisation']);

Route::get('/matiere/{slug}', [PageController::class, 'matiere']);

