@extends('layouts.app')

@section('content')

<!-- Bannière -->
<section class="bg-primary text-white py-5">
    <div class="container">

        <!-- Fil d'Ariane -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="/" class="text-white text-decoration-none">
                        Accueil
                    </a>
                </li>

                <li class="breadcrumb-item">
                    <a href="/repetiteurs" class="text-white text-decoration-none">
                        Nos domaines d'enseignement
                    </a>
                </li>

                <li class="breadcrumb-item active text-white" aria-current="page">
                    {{ $matiere['titre'] }}
                </li>
            </ol>
        </nav>

        <div class="text-center mt-4">

            <h1 class="display-4 fw-bold">
                {{ $matiere['titre'] }}
            </h1>

            <p class="lead">
                {{ $matiere['description'] }}
            </p>

        </div>

    </div>
</section>

<!-- Présentation -->
<section class="py-5">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-5 mb-4">

                <img src="{{ asset('images/' . $matiere['image']) }}"
                     class="img-fluid rounded shadow"
                     alt="{{ $matiere['titre'] }}">

            </div>

            <div class="col-lg-7">

                <h2>Présentation</h2>

                <p>
                    Chez <strong>Maison des Répétiteurs</strong>, nous accompagnons chaque apprenant
                    avec une méthode adaptée à son niveau afin de favoriser sa réussite scolaire.
                </p>

                <p>
                    Nos cours sont dispensés à domicile dans un cadre propice à l'apprentissage,
                    avec un suivi personnalisé et des objectifs clairement définis.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- Niveaux -->
<section class="bg-light py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            Niveaux concernés
        </h2>

        <div class="row">

            @foreach($matiere['niveaux'] as $niveau)

                <div class="col-md-4 mb-3">

                    <div class="card shadow-sm h-100">

                        <div class="card-body text-center">

                            <h4>{{ $niveau }}</h4>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

<!-- Notre accompagnement -->
<section class="py-5">

    <div class="container">

        <h2 class="mb-4">
            Notre accompagnement
        </h2>

        <div class="row">

            <div class="col-md-6">

                <ul class="list-group">

                    <li class="list-group-item">
                        ✔ Aide aux devoirs
                    </li>

                    <li class="list-group-item">
                        ✔ Remise à niveau
                    </li>

                    <li class="list-group-item">
                        ✔ Préparation aux évaluations
                    </li>

                </ul>

            </div>

            <div class="col-md-6">

                <ul class="list-group">

                    <li class="list-group-item">
                        ✔ Suivi personnalisé
                    </li>

                    <li class="list-group-item">
                        ✔ Méthode adaptée
                    </li>

                    <li class="list-group-item">
                        ✔ Accompagnement vers la réussite
                    </li>

                </ul>

            </div>

        </div>

    </div>

</section>

<!-- Bouton Retour -->
<section class="pb-5">

    <div class="container text-center">

        <a href="/repetiteurs" class="btn btn-primary btn-lg">
            ← Retour aux domaines d'enseignement
        </a>

    </div>

</section>

@endsection
