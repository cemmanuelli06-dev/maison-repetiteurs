@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="py-5 bg-light">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h1 class="display-4 fw-bold">
                    La réussite scolaire commence par un accompagnement de qualité.
                </h1>

                <p class="lead mt-4">
                    Maison des Répétiteurs met à votre disposition des enseignants
                    qualifiés pour accompagner les élèves du primaire au lycée,
                    directement à domicile en Côte d'Ivoire.
                </p>

                <div class="mt-4">

                    <a href="/contact" class="btn btn-primary btn-lg me-3">
                        Nous contacter
                    </a>

                    <a href="/repetiteurs" class="btn btn-outline-primary btn-lg">
                        Nos domaines d'enseignement
                    </a>

                </div>

            </div>

            <div class="col-lg-6 text-center">

                <img src="{{ asset('images/hero.webp') }}"
                     class="img-fluid rounded shadow"
                     alt="Maison des Répétiteurs">

            </div>

        </div>

    </div>

</section>

<!-- A PROPOS -->
<section class="py-5">

    <div class="container text-center">

        <h2 class="mb-4">
            Pourquoi choisir Maison des Répétiteurs ?
        </h2>

        <p class="lead">
            Nous proposons un accompagnement personnalisé pour aider chaque élève
            à développer ses compétences, améliorer ses résultats scolaires
            et gagner en confiance.
        </p>

    </div>

</section>

<!-- NOS ATOUTS -->
<section class="bg-light py-5">

    <div class="container">

        <div class="row g-4">

            <div class="col-md-3">

                <div class="card shadow-sm h-100 text-center">

                    <div class="card-body">

                        <h1>👨‍🏫</h1>

                        <h4>Enseignants qualifiés</h4>

                        <p>
                            Des répétiteurs compétents et expérimentés.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card shadow-sm h-100 text-center">

                    <div class="card-body">

                        <h1>🏠</h1>

                        <h4>Cours à domicile</h4>

                        <p>
                            Les cours se déroulent chez vous, dans un environnement adapté.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card shadow-sm h-100 text-center">

                    <div class="card-body">

                        <h1>📚</h1>

                        <h4>Suivi personnalisé</h4>

                        <p>
                            Chaque élève bénéficie d'un accompagnement adapté à son niveau.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card shadow-sm h-100 text-center">

                    <div class="card-body">

                        <h1>🎯</h1>

                        <h4>Objectif réussite</h4>

                        <p>
                            Notre priorité est l'amélioration durable des résultats scolaires.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection