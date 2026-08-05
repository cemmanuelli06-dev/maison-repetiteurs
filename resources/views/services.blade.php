@extends('layouts.app')

@section('content')

<!-- BANNIÈRE SERVICES -->

<section class="py-5 bg-light">

    <div class="container text-center">

        <h1 class="display-5 fw-bold">
            Nos Services
        </h1>

        <p class="lead mt-3">
            Maison des Répétiteurs accompagne les élèves du primaire au lycée
            avec des solutions adaptées à leurs besoins.
        </p>

    </div>

</section>


<!-- LISTE DES SERVICES -->

<section class="py-5">

    <div class="container">

        <div class="row g-4">


            <div class="col-md-4">

                <div class="card shadow-sm h-100 text-center">

                    <div class="card-body">

                        <h1>🏠</h1>

                        <h4>
                            Cours à domicile
                        </h4>

                        <p>
                            Des cours individuels dispensés au domicile de l'élève
                            pour un meilleur suivi et une progression régulière.
                        </p>

                    </div>

                </div>

            </div>



            <div class="col-md-4">

                <div class="card shadow-sm h-100 text-center">

                    <div class="card-body">

                        <h1>📚</h1>

                        <h4>
                            Soutien scolaire
                        </h4>

                        <p>
                            Un accompagnement personnalisé pour renforcer les
                            connaissances et améliorer les résultats scolaires.
                        </p>

                    </div>

                </div>

            </div>



            <div class="col-md-4">

                <div class="card shadow-sm h-100 text-center">

                    <div class="card-body">

                        <h1>🎓</h1>

                        <h4>
                            Préparation aux examens
                        </h4>

                        <p>
                            Préparation au CEPE, BEPC, BAC et aux différents
                            contrôles avec des méthodes adaptées.
                        </p>

                    </div>

                </div>

            </div>



            <div class="col-md-4">

                <div class="card shadow-sm h-100 text-center">

                    <div class="card-body">

                        <h1>📝</h1>

                        <h4>
                            Aide aux devoirs
                        </h4>

                        <p>
                            Assistance dans les exercices, révisions et
                            compréhension des cours.
                        </p>

                    </div>

                </div>

            </div>



            <div class="col-md-4">

                <div class="card shadow-sm h-100 text-center">

                    <div class="card-body">

                        <h1>🎯</h1>

                        <h4>
                            Remise à niveau
                        </h4>

                        <p>
                            Des séances adaptées aux élèves ayant besoin de
                            reprendre certaines bases.
                        </p>

                    </div>

                </div>

            </div>



            <div class="col-md-4">

                <div class="card shadow-sm h-100 text-center">

                    <div class="card-body">

                        <h1>👨‍🏫</h1>

                        <h4>
                            Suivi personnalisé
                        </h4>

                        <p>
                            Un suivi régulier entre répétiteur, élève et parents.
                        </p>

                    </div>

                </div>

            </div>


        </div>

    </div>

</section>


<!-- APPEL À L'ACTION -->

<section class="py-5 bg-primary text-white">

    <div class="container text-center">

        <h2>
            Offrez à votre enfant un accompagnement adapté
        </h2>

        <p class="lead">
            Contactez Maison des Répétiteurs pour trouver un enseignant.
        </p>


        <a href="/contact" class="btn btn-light btn-lg">
            Nous contacter
        </a>


    </div>

</section>


@endsection