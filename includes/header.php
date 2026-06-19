<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>
  <nav class="navbar">
        <div class="navbar-container">
            <div class="logo">
                <a href="/mini_project">
                    <img src="/mini_project/public/assets/images/logo.png" alt="Logo">
                </a>
            </div>
            
            <div class="menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul class="nav-links">
                <li><a href="/mini_project">Accueil</a></li>
                <li><a href="">Nos véhicules</a></li>
                <li><a href="">Contact</a></li>
                <?php if (isset($_SESSION['user_id'])) { ?>

                        <li><a href="/mini_project/service/logout.php" class="nav-link btn-client">Se déconnecter</a></li>
                        <li><a href="" class="nav-link btn-client"><i class="fa-solid fa-user"></i> Profile</a></li>

                    <?php } else { ?>

                        <li><a href="/mini_project/public/login.php" class="btn-client">Se connecter</a></li>

                    <?php }?>

              </ul>
              
        </div>
    </nav>
    