<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Maison des Répétiteurs</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="/">

            <img src="{{ asset('images/logo.jpeg') }}"
                 alt="Logo"
                 width="55"
                 height="45"
                 class="me-2 rounded">

            <strong>Maison des Répétiteurs</strong>

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/">Accueil</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/services">Services</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/repetiteurs">
                        Domaines d'enseignement
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/a-propos">
                        À propos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/contact">
                        Contact
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<main>

    @yield('content')

</main>

<footer class="bg-dark text-white pt-5 pb-3 mt-5">

    <div class="container">

        <div class="row">

            <div class="col-md-4">

                <h5>Maison des Répétiteurs</h5>

                <p>
                    Nous accompagnons les élèves du primaire au lycée
                    grâce à un enseignement personnalisé à domicile.
                </p>

            </div>

            <div class="col-md-4">

                <h5>Navigation</h5>

                <ul class="list-unstyled">

                    <li><a href="/" class="text-white text-decoration-none">Accueil</a></li>

                    <li><a href="/services" class="text-white text-decoration-none">Services</a></li>

                    <li><a href="/repetiteurs" class="text-white text-decoration-none">Domaines d'enseignement</a></li>

                    <li><a href="/a-propos" class="text-white text-decoration-none">À propos</a></li>

                    <li><a href="/contact" class="text-white text-decoration-none">Contact</a></li>

                </ul>

            </div>

            <div class="col-md-4">

                <h5>Nous contacter</h5>

                <p>📞 Téléphone1/whatsapp : + 225 0160678564</p>

                <p>📞 Téléphone2/whatsapp : + 225 0170544410</p>

                <p>📧 E-mail : maison.repetiteurs@gmail.com</p>

                <p>📍 Abidjan - Côte d'Ivoire</p>

            </div>

        </div>

        <hr>

        <div class="text-center">

            © {{ date('Y') }} Maison des Répétiteurs - Tous droits réservés.

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>