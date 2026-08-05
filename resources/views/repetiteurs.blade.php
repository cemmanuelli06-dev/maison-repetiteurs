@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h1 class="text-center mb-5">
        Nos domaines d'enseignement
    </h1>

    <div class="row g-4">

        <!-- Mathématiques -->
        <div class="col-md-3">
            <div class="card shadow-sm h-100">

                <a href="/matiere/mathematiques">
                    <img src="{{ asset('images/mathematiques.jpg') }}"
                        class="card-img-top"
                        alt="Mathématiques">
                </a>

                <div class="card-body text-center">

                    <h4>
                        <a href="/matiere/mathematiques" class="text-decoration-none text-dark">
                            📐 Mathématiques
                        </a>
                    </h4>

                    <p>
                        Enseignants qualifiés du primaire jusqu'à la Terminale.
                    </p>

                </div>

            </div>
        </div>

        <!-- Français -->
        <div class="col-md-3">
            <div class="card shadow-sm h-100">

                <a href="/matiere/francais">
                    <img src="{{ asset('images/francais.png') }}"
                        class="card-img-top"
                        alt="Français">
                </a>

                <div class="card-body text-center">

                    <h4>
                        <a href="/matiere/francais" class="text-decoration-none text-dark">
                            📖 Français
                        </a>
                    </h4>

                    <p>
                        Lecture, grammaire, orthographe, rédaction et expression écrite.
                    </p>

                </div>

            </div>
        </div>

        <!-- Anglais -->
        <div class="col-md-3">
            <div class="card shadow-sm h-100">

                <a href="/matiere/anglais">
                    <img src="{{ asset('images/anglais.png') }}"
                        class="card-img-top"
                        alt="Anglais">
                </a>

                <div class="card-body text-center">

                    <h4>
                        <a href="/matiere/anglais" class="text-decoration-none text-dark">
                            🇬🇧 Anglais
                        </a>
                    </h4>

                    <p>
                        Apprentissage de l'anglais pour tous les niveaux.
                    </p>

                </div>

            </div>
        </div>

        <!-- Physique-Chimie -->
        <div class="col-md-3">
            <div class="card shadow-sm h-100">

                <a href="/matiere/physique-chimie">
                    <img src="{{ asset('images/physique.jpg') }}"
                        class="card-img-top"
                        alt="Physique-Chimie">
                </a>

                <div class="card-body text-center">

                    <h4>
                        <a href="/matiere/physique-chimie" class="text-decoration-none text-dark">
                            ⚛️ Physique-Chimie
                        </a>
                    </h4>

                    <p>
                        Préparation aux devoirs, examens et évaluations scientifiques.
                    </p>

                </div>

            </div>
        </div>

        <!-- SVT -->
        <div class="col-md-3">
            <div class="card shadow-sm h-100">

                <a href="/matiere/svt">
                    <img src="{{ asset('images/svt.jpg') }}"
                        class="card-img-top"
                        alt="SVT">
                </a>

                <div class="card-body text-center">

                    <h4>
                        <a href="/matiere/svt" class="text-decoration-none text-dark">
                            🧬 SVT
                        </a>
                    </h4>

                    <p>
                        Sciences de la Vie et de la Terre avec un accompagnement personnalisé.
                    </p>

                </div>

            </div>
        </div>

        <!-- Histoire-Géographie -->
        <div class="col-md-3">
            <div class="card shadow-sm h-100">

                <a href="/matiere/histoire-geographie">
                    <img src="{{ asset('images/histoire.png') }}"
                        class="card-img-top"
                        alt="Histoire-Géographie">
                </a>

                <div class="card-body text-center">

                    <h4>
                        <a href="/matiere/histoire-geographie" class="text-decoration-none text-dark">
                            🌍 Histoire-Géographie
                        </a>
                    </h4>

                    <p>
                        Comprendre les événements historiques et les réalités géographiques.
                    </p>

                </div>

            </div>
        </div>

        <!-- Philosophie -->
        <div class="col-md-3">
            <div class="card shadow-sm h-100">

                <a href="/matiere/philosophie">
                    <img src="{{ asset('images/philosophie.jpg') }}"
                        class="card-img-top"
                        alt="Philosophie">
                </a>

                <div class="card-body text-center">

                    <h4>
                        <a href="/matiere/philosophie" class="text-decoration-none text-dark">
                            💭 Philosophie
                        </a>
                    </h4>

                    <p>
                        Préparation à la dissertation et à l'explication de texte.
                    </p>

                </div>

            </div>
        </div>

        <!-- Alphabétisation -->
        <div class="col-md-3">
            <div class="card shadow-sm h-100">

                <a href="/matiere/alphabetisation">
                    <img src="{{ asset('images/alphabetisation.png') }}"
                        class="card-img-top"
                        alt="Alphabétisation">
                </a>

                <div class="card-body text-center">

                    <h4>
                        <a href="/matiere/alphabetisation" class="text-decoration-none text-dark">
                            ✍️ Alphabétisation
                        </a>
                    </h4>

                    <p>
                        Apprentissage de la lecture, de l'écriture et des bases du français pour enfants et adultes.
                    </p>

                </div>

            </div>
        </div>

    </div>

</div>

@endsection