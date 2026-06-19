<?php
    session_start();
    if(isset($_SESSION["user_id"])){
        header("location: ..");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/header.css">
</head>
<body>

<?php include "../includes/header.php" ?>

    <div class="auth-container">
        <form class="auth-form" id="loginForm" method="post" action="../service/login.php">
            <h2>Connexion</h2>

                <?php 

                if(isset($_SESSION["error"]))
                {

                    if($_SESSION["error"] == "Vous n'êtes pas connecté, veuillez vous connecter")
                    {
                        echo "<div class='error'>" .$_SESSION['error']. "</div>";
                        unset($_SESSION["error"]);
                    }

                    if($_SESSION["error"] == "Email invalide")
                    {
                        echo "<div class='error'>" .$_SESSION['error']. "</div>";
                        unset($_SESSION["error"]);
                    }

                    if($_SESSION["error"] == "Email n'existe pas, veuillez vérifier ou créer un compte")
                    {
                        echo "<div class='error'>" .$_SESSION['error']. "</div>";
                        unset($_SESSION["error"]);
                    }

                    if( $_SESSION["error"] == "Mot de passe invalide")
                    {
                        echo "<div class='error'>" .$_SESSION['error']. "</div>";
                        unset($_SESSION["error"]);
                    }

                    if($_SESSION["error"] == "Mot de passe incorrecte")
                    {
                        echo "<div class='error'>" .$_SESSION['error']. "</div>";
                        unset($_SESSION["error"]);
                    }
                }
            
                if(isset($_SESSION["success"]) && $_SESSION["success"] == "Inscription réussie")
                {
                    echo "<div class='success'>" .$_SESSION['success']. "</div>";
                    unset($_SESSION["success"]);
                }
           
                ?>

            <div class="form-group">
                <input type="email" name="email" id="email" placeholder="Email" required/> 
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="form-group">
                <input type="password" name="pass" id="password" placeholder="Mot de passe" required/>
                <i class="fa-solid fa-lock"></i>
            </div>
            <div style="color: red; text-align:center; margin-bottom:20px">
                <?php 
                if(isset($_SESSION['erreur2']))
                {
                  echo "Le Mot de passe que vous avez entrer est incorrect ! ressayer";
                  unset($_SESSION["erreur2"]);
                }
                ?>
            </div>
            <input type="submit" class="auth-btn" value="Se Connecter"/>
            <div class="auth-links">
                <p>Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
            </div>
        </form>
    </div>
</body>
</html>