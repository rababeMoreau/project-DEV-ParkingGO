
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ParkiGo | Réservation de parking</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">

    <a href="index.php" class="logo">
        <span>Parki</span>Go.
    </a>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="#services">Services</a>
        <a href="#about">À propos</a>
    </nav>

    <div class="nav-buttons">
        <a href="login.php" class="login-btn">Connexion</a>
        <a href="register.php" class="register-btn">S'inscrire</a>
    </div>

</header>


<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <span class="subtitle">STATIONNEMENT INTELLIGENT</span>

        <h1>
            Trouvez votre place de parking
            <span>en quelques secondes.</span>
        </h1>

        <p>
            Recherchez, comparez et réservez votre place
            de parking facilement et rapidement.
        </p>

        <!-- SEARCH FORM -->
        <form action="parkings.php" method="GET" class="search-box">

            <div class="form-group">
                <label>Localisation</label>
                <input
                    type="text"
                    name="ville"
                    placeholder="Ex: Casablanca"
                    required
                >
            </div>

            <div class="form-group">
                <label>Date d'arrivée</label>
                <input
                    type="date"
                    name="date"
                    id="date"
                    required
                >
            </div>

            <div class="form-group">
                <label>Heure d'arrivée</label>
                <input
                    type="time"
                    name="heure"
                    required
                >
            </div>

            <button type="submit" class="search-btn">
                Rechercher
            </button>

        </form>

    </div>

</section>


<!-- SERVICES -->
<section class="services" id="services">

    <div class="section-title">
        <span>POURQUOI PARKIGO ?</span>
        <h2>Un stationnement plus simple</h2>
        <p>Profitez d'une expérience de réservation rapide et sécurisée.</p>
    </div>

    <div class="service-container">

        <div class="service-card">
            <div class="service-icon">📍</div>
            <h3>Recherche facile</h3>
            <p>
                Trouvez les parkings disponibles
                près de votre destination.
            </p>
        </div>

        <div class="service-card">
            <div class="service-icon">🅿️</div>
            <h3>Réservation rapide</h3>
            <p>
                Réservez votre place en quelques
                clics et gagnez du temps.
            </p>
        </div>

        <div class="service-card">
            <div class="service-icon">🔒</div>
            <h3>Réservation sécurisée</h3>
            <p>
                Obtenez une référence de réservation
                et un QR Code.
            </p>
        </div>

    </div>

</section>


<!-- ABOUT -->
<section class="about" id="about">

    <div>
        <span class="subtitle">À PROPOS DE NOUS</span>

        <h2>Votre place vous attend !</h2>

        <p>
            ParkiGo est une plateforme qui facilite
            la recherche et la réservation des places
            de stationnement.

            Notre objectif est de simplifier le
            stationnement et d'améliorer l'expérience
            des automobilistes.
        </p>

        <a href="register.php" class="register-btn">
            Rejoindre ParkiGo
        </a>
    </div>

</section>


<!-- FOOTER -->
<footer>

    <h2>ParkiGo.</h2>

    <p>
        © 2026 ParkiGo - Tous droits réservés.
    </p>

</footer>

<script src="script.js"></script>

</body>
</html>
