<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function accueil()
    {
        return view('accueil');
    }

    public function apropos()
    {
        return view('apropos');
    }

    public function services()
    {
        return view('services');
    }

    public function contact()
    {
        return view('contact');
    }

    public function repetiteurs()
    {
        return view('repetiteurs');
    }

    public function mathematiques()
    {
        return view('mathematiques');
    }

    public function francais()
    {
        return view('francais');
    }

    public function anglais()
    {
        return view('anglais');
    }

    public function physiqueChimie()
    {
        return view('physique-chimie');
    }

    public function svt()
    {
        return view('svt');
    }

    public function histoireGeographie()
    {
        return view('histoire-geographie');
    }

    public function philosophie()
    {
        return view('philosophie');
    }

    public function alphabetisation()
    {
        return view('alphabetisation');
    }

    public function matiere($slug)
    {
        $matieres = [

            'mathematiques' => [
                'titre' => 'Mathématiques',
                'image' => 'mathematiques.jpg',
                'description' => 'Développez la logique, le raisonnement et les compétences en calcul grâce à un accompagnement personnalisé.',
                'niveaux' => ['Primaire', 'Collège', 'Lycée'],
            ],

            'francais' => [
                'titre' => 'Français',
                'image' => 'francais.png',
                'description' => 'Améliorez la lecture, la grammaire, l’orthographe, la rédaction et l’expression écrite.',
                'niveaux' => ['Primaire', 'Collège', 'Lycée'],
            ],

            'anglais' => [
                'titre' => 'Anglais',
                'image' => 'anglais.png',
                'description' => 'Apprenez l’anglais à l’oral comme à l’écrit avec des méthodes simples et efficaces.',
                'niveaux' => ['Primaire', 'Collège', 'Lycée'],
            ],

            'physique-chimie' => [
                'titre' => 'Physique-Chimie',
                'image' => 'physique.jpg',
                'description' => 'Comprendre les phénomènes physiques et chimiques grâce à des explications claires.',
                'niveaux' => ['Collège', 'Lycée'],
            ],

            'svt' => [
                'titre' => 'SVT',
                'image' => 'svt.jpg',
                'description' => 'Maîtrisez les Sciences de la Vie et de la Terre avec un accompagnement adapté.',
                'niveaux' => ['Collège', 'Lycée'],
            ],

            'histoire-geographie' => [
                'titre' => 'Histoire-Géographie',
                'image' => 'histoire.png',
                'description' => 'Comprendre les événements historiques et les réalités géographiques.',
                'niveaux' => ['Primaire', 'Collège', 'Lycée'],
            ],

            'philosophie' => [
                'titre' => 'Philosophie',
                'image' => 'philosophie.jpg',
                'description' => 'Préparation à la dissertation et à l’explication de texte.',
                'niveaux' => ['Lycée'],
            ],

            'alphabetisation' => [
                'titre' => 'Alphabétisation',
                'image' => 'alphabetisation.png',
                'description' => 'Apprendre à lire, écrire et communiquer en français.',
                'niveaux' => ['Enfants', 'Adultes'],
            ],
        ];

        if (!array_key_exists($slug, $matieres)) {
            abort(404);
        }

        return view('matiere', [
            'matiere' => $matieres[$slug],
        ]);
    }
}
