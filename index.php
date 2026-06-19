<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diamond Auto</title>
    <link rel="stylesheet" href="public/assets/css/header.css" />
    <link rel="stylesheet" href="public/assets/css/footer.css" />
    <link rel="stylesheet" href="public/assets/css/style.css" />

</head>

<body>

    <?php include "includes/header.php"; ?>

    <section id="home" class="hero-section">
        <div class="hero-content">
            <h1>Diamond Auto</h1>
            <p>Votre destination pour les voitures de luxe, sportives et élégantes.</p>
            <a href="" class="hero-btn">Découvrir nos véhicules</a>
        </div>
    </section>

    <section id="vehicles" class="vehicles-section">
        <h2>Nos véhicules</h2>

        <div class="filters">
            <a href="#" class="filter-btn active">Tous</a>
            <a href="#" class="filter-btn">Berline</a>
            <a href="#" class="filter-btn">SUV</a>
            <a href="#" class="filter-btn">Sportive</a>
            <a href="#" class="filter-btn">Luxe</a>
        </div>

        <div class="vehicles-grid">
            <div class="vehicle-card">
                <img src="public/assets/images/rolls_royce_wraith.jpg" alt="Rolls-Royce Wraith">
                <div class="vehicle-info">
                    <h3>Rolls-Royce Wraith</h3>
                    <p>Luxe, silence et élégance absolue.</p>
                    <span class="price">À partir de 2 800 000 DH</span>
                </div>
            </div>

            <div class="vehicle-card">
                <img src="public/assets/images/bugatti_chiron.png" alt="Buggati Chiron">
                <div class="vehicle-info">
                    <h3>Buggati Chiron</h3>
                    <p>La performance ultime dans un design exceptionnel.</p>
                    <span class="price">À partir de 3 200 000 DH</span>
                </div>
            </div>

            <div class="vehicle-card">
                <img src="public/assets/images/mercedes_AMG_G63.jpeg" alt="Mercedes AMG G63">
                <div class="vehicle-info">
                    <h3>Mercedes AMG G63</h3>
                    <p>L'excellence allemande au service du prestige.</p>
                    <span class="price">À partir de 2 500 000 DH</span>
                </div>
            </div>
        </div>
    </section>

    <section id="arrivals" class="arrivals-section">
        <h2>Nouveaux arrivages</h2>

        <div class="arrivals-container">
            <div class="arrival-card">
                <img src="public/assets/images/rolls_royce_wraith.jpg" alt="Rolls-Royce Wraith">
                <div class="arrival-content">
                    <h3>Rolls-Royce Wraith</h3>
                    <p>Le silence du luxe, la voix de l'élégance.</p>
                </div>
            </div>

            <div class="arrival-card">
                <img src="public/assets/images/bugatti_chiron.png" alt="Buggati Chiron">
                <div class="arrival-content">
                    <h3>Buggati Chiron</h3>
                    <p>La performance ultime dans un design exceptionnel.</p>
                </div>
            </div>

            <div class="arrival-card">
                <img src="public/assets/images/mercedes_AMG_G63.jpeg" alt="Mercedes AMG G63">
                <div class="arrival-content">
                    <h3>Mercedes AMG G63</h3>
                    <p>L'excellence allemande au service du raffinement.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="about-section">
        <div class="about-content">
            <div class="about-text">
                <h2>Notre Histoire</h2>
                <p>
                    Depuis plus de 3 ans, Diamond Auto est spécialisé dans la vente de voitures
                    de luxe neuves et d'occasion. Notre objectif est de proposer des véhicules
                    d'exception à une clientèle exigeante.
                </p>

                <div class="stats">
                    <div class="stat-item">
                        <span class="stat-number">3+</span>
                        <span class="stat-label">Années d'expérience</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Véhicules vendus</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Clients satisfaits</span>
                    </div>
                </div>
            </div>

            <div class="about-image">
                <img src="public/assets/images/banner.png" alt="Banner Diamond Auto">
            </div>
        </div>
    </section>

    <?php include "includes/footer.html" ?>

</body>

</html>