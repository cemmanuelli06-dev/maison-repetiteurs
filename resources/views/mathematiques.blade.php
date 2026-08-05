@extends('layouts.app')

@section('content')

<!-- Bannière -->
<section class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="display-4">Mathématiques</h1>
        <p class="lead">
            Développer le raisonnement, la logique et la maîtrise des calculs.
        </p>
    </div>
</section>

<!-- Présentation -->
<section class="py-5">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-5 mb-4">
                <img src="{{ asset('images/mathematiques.jpg') }}"
                     class="img-fluid rounded shadow"
                     alt="Mathématiques">
            </div>

            <div class="col-lg-7">

                <h2>Pourquoi suivre des cours de mathématiques ?</h2>

                <p>
                    Les mathématiques occupent une place essentielle dans le parcours scolaire.
                    Nos répétiteurs accompagnent les élèves afin de renforcer leurs connaissances,
                    d'améliorer leurs résultats et de développer leur confiance.
                </p>

                <p>
                    Chaque séance est adaptée au niveau de l'élève et à ses difficultés afin
                    d'assurer une progression régulière.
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

        <div class="row text-center">

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h4>🎒 Primaire</h4>
                        <p>Calcul, numération, géométrie et résolution de problèmes.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h4>📚 Collège</h4>
                        <p>Algèbre, géométrie, statistiques et préparation aux contrôles.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h4>🎓 Lycée</h4>
                        <p>Analyse, fonctions, probabilités et préparation au Baccalauréat.</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- Ce que nous proposons -->
<section class="py-5">

    <div class="container">

        <h2 class="mb-4">
            Nos prestations
        </h2>

        <ul class="list-group">

            <li class="list-group-item">✔ Remise à niveau</li>

            <li class="list-group-item">✔ Aide aux devoirs</li>

            <li class="list-group-item">✔ Préparation aux évaluations</li>

            <li class="list-group-item">✔ Préparation au CEPE</li>

            <li class="list-group-item">✔ Préparation au BEPC</li>

            <li class="list-group-item">✔ Préparation au Baccalauréat</li>

        </ul>

    </div>

</section>

<!-- Notre méthode -->
<section class="bg-light py-5">

    <div class="container">

        <h2 class="mb-4">
            Notre méthode
        </h2>

        <p>
            Nos répétiteurs évaluent d'abord les besoins de chaque élève,
            puis mettent en place un accompagnement personnalisé.
            Les explications sont adaptées au rythme de l'apprenant afin
            de favoriser une progression durable.
        </p>

    </div>

</section>

@endsection