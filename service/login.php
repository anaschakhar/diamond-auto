<?php
    session_start();
    require_once '../config/connexion.php';

    if(isset($_POST["email"]) && isset($_POST["pass"]))
    { 
        $email = $_POST["email"];
        $pass = $_POST["pass"];

        $query = "SELECT email
                  FROM users 
                  WHERE email = :email";

        $statement = $connection->prepare($query);
        $statement->execute(array(":email" => $email));
        $data = $statement->fetch(PDO::FETCH_ASSOC);

        if(!empty($email) && preg_match("/^[a-zA-Z0-9À-ÿ._+-]{5,30}@[a-zA-Z]{5,15}\.[a-zA-Z]{2,3}$/", $email))
        {
            if(!empty($data))
            {
                if(!empty($pass))
                {

                    $sql = "SELECT id, password
                            FROM users
                            WHERE email = :email";

                    $stmt = $connection->prepare($sql);
                    $stmt->execute(array(":email" => $email));
                    $data=$stmt->fetch(PDO::FETCH_ASSOC);

                        if (password_verify($pass,$data['password']))
                        {
                            $_SESSION["user_id"] = $data["id"];

                            $connection = null;

                            header("location: ../index.php");
                            exit;
                        }
                        else 
                        {

                            $_SESSION["error"] = "Mot de passe incorrecte";
                            header("location: ../public/login.php");
                            exit;
                        }
                }
                else
                {

                    $_SESSION["error"] = "Mot de passe invalide";
                    header("location:../public/login.php");
                    exit;
                }
            }
            else
            {

                $_SESSION["error"] = "Email n'existe pas, veuillez vérifier ou créer un compte";
                header("location: ../public/login.php");
                exit;
            }
        }
        else
        {

            $_SESSION["error"] = "Email invalide";
            header("location: ../public/login.php");
            exit;
        }
    }
    else 
    {
        header("location: ../index.php");
        exit;
    }

?>