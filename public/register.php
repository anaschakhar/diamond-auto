<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="assets/css/register.css">
    <link rel="stylesheet" href="assets/css/header.css">

</head>
<body>

    <?php include "../includes/header.php"; ?>

    <div class="auth-container">
        <form class="auth-form" id="registerForm" method="post" action="../service/register.php">
            <h2>Créer un compte</h2>
            
                <?php 

                    if(isset($_SESSION["error"]))
                    {
                        if($_SESSION["error"] == "Prénom invalide")
                        {
                            echo "<div class='error'>".$_SESSION["error"]."</div>";
                            unset($_SESSION["error"]);
                        }

                        if($_SESSION["error"] == "Nom invalide")
                        {
                            echo "<div class='error'>".$_SESSION["error"]."</div>";
                            unset($_SESSION["error"]);
                        }

                        if($_SESSION["error"] == "Email invalide")
                        {
                            echo "<div class='error'>".$_SESSION["error"]."</div>";
                            unset($_SESSION["error"]);
                        }

                        if($_SESSION["error"] == "Email déjà utilisé")
                        {
                            echo "<div class='error'>".$_SESSION["error"]."</div>";
                            unset($_SESSION["error"]);
                        }

                        if( $_SESSION["error"] == "Téléphone invalide")
                        {
                            echo "<div class='error'>".$_SESSION["error"]."</div>";
                            unset($_SESSION["error"]);
                        }

                        if($_SESSION["error"] == "Adresse invalide")
                        {
                            echo "<div class='error'>".$_SESSION["error"]."</div>";
                            unset($_SESSION["error"]);
                        }

                        if($_SESSION["error"] == "CIN invalide")
                        {
                            echo "<div class='error'>".$_SESSION["error"]."</div>";
                            unset($_SESSION["error"]);
                        }

                        if($_SESSION["error"] == "CIN déjà utilisé")
                        {
                            echo "<div class='error'>".$_SESSION["error"]."</div>";
                            unset($_SESSION["error"]);
                        }

                        if($_SESSION["error"] == "Mot de passe invalide, le mot de passe doit contenir au moins 8 caractères")
                        {
                            echo "<div class='error'>".$_SESSION["error"]."</div>";
                            unset($_SESSION["error"]);
                        }

                        if($_SESSION["error"] == "Les mots de passe ne correspondent pas")
                        {
                            echo "<div class='error'>".$_SESSION["error"]."</div>";
                            unset($_SESSION["error"]);
                        }
                    }
                ?>
           
            <div class="form-row">
                <div class="form-group"> 
                    <input type="text" id="firstName" placeholder="prénom" required pattern="[A-Za-z ]{3,15}" name="firstName" />
                </div>
                <div class="form-group">
                    <input type="text" id="lastName" placeholder="nom" required pattern="[A-Za-z ]{3,15}" name="lastName"/>
                </div>
            </div>
            <div class="form-group">
                <input type="email" id="email" placeholder="Email" required name="email" />
            </div>
            <div class="form-group">
                <input type="tel" id="phone" placeholder="Téléphone" required name="phoneNumber" pattern="^0[5-7]\d{8}$" />
            </div>
            <div class="form-group">
                <input type="text" id="adress" placeholder="Adresse" required name="address" pattern="[A-Za-z0-9]{5,20}"/>
            </div>
            <div class="form-group">
                <input type="text" placeholder="CIN" required name="CIN" pattern="^[A-Za-z]{1,2}\d{6,7}$"/>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <input type="password" id="password" placeholder="Mot de passe" required name="password" />
                </div>
                <div class="form-group">
                    <input type="password" id="confirmPassword" placeholder="Confirmer le mot de passe" required name="confirmPassword" />
                </div>
            </div>
            <input type="submit" value="S'inscrire" class="auth-btn"/>
            <div class="auth-links">
                <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
            </div>
        </form>
    </div>
 
</body>
</html>