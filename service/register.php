<?php
session_start();

require_once '../config/connexion.php';

if (
    isset($_POST["firstName"]) && isset($_POST["lastName"]) && isset($_POST["email"]) && isset($_POST["phoneNumber"])
    && isset($_POST["address"]) && isset($_POST["CIN"]) && isset($_POST["password"]) && isset($_POST["confirmPassword"])
) {
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $email = $_POST["email"];
    $phoneNumber = $_POST["phoneNumber"];
    $address = $_POST["address"];
    $CIN = $_POST["CIN"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];


    $queryCIN = "SELECT cin
                    FROM users
                    WHERE cin = :CIN ";

    $statement = $connection->prepare($queryCIN);
    $statement->execute(array(":CIN" => $CIN));
    $dataCIN = $statement->fetch(PDO::FETCH_ASSOC);

    $queryEmail = "SELECT email
                       FROM users
                       WHERE email = :email";

    $statement = $connection->prepare($queryEmail);
    $statement->execute(array(":email" => $email));
    $dataEmail = $statement->fetch(PDO::FETCH_ASSOC);

    if (!empty($firstName) && preg_match("/[A-Za-z ]{3,15}/", $firstName)) {
        if (!empty($lastName) && preg_match("/[A-Za-z ]{3,15}/", $lastName)) {
            if (!empty($email) && preg_match("/^[a-zA-Z0-9À-ÿ._+-]{5,30}@[a-zA-Z]{5,15}\.[a-zA-Z]{2,3}$/", $email)) {
                if (empty($dataEmail)) {
                    if (!empty($phoneNumber) && preg_match("/^0[5-7]\d{8}$/", $phoneNumber)) {
                        if (!empty($address) && preg_match("/[A-Za-z0-9]{5,20}/", $address)) {
                            if (!empty($CIN) && preg_match("/^[A-Za-z]{1,2}\d{6,7}$/", $CIN)) {
                                if (empty($dataCIN)) {
                                    if (!empty($password) && strlen($password) >= 8) {
                                        if (!empty($confirmPassword) && strlen($confirmPassword) ==  strlen($password)) {
                                            if ($password == $confirmPassword) {

                                                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                                                $insertion = "INSERT INTO users(firstName, lastName, phoneNumber, CIN, email, password, address)
                                                                  VALUES(:firstName, :lastName, :phoneNumber, :CIN, :email, :password, :address)";

                                                $statement = $connection->prepare($insertion);
                                                $statement->execute(array(
                                                    ":firstName" => $firstName,
                                                    ":lastName" => $lastName,
                                                    ":phoneNumber" => $phoneNumber,
                                                    ":CIN" => $CIN,
                                                    ":email" => $email,
                                                    ":password" => $hashedPassword,
                                                    ":address" => $address
                                                ));

                                                $connection = null;

                                                $_SESSION["success"] = "Inscription réussie";
                                                header("location: ../public/login.php");
                                                exit;
                                            } else {

                                                $_SESSION["error"] = "Les mots de passe ne correspondent pas";
                                                header("location: ../public/register.php");
                                                exit;
                                            }
                                        } else {

                                            $_SESSION["error"] = "Les mots de passe ne correspondent pas";
                                            header("location: ../public/register.php");
                                            exit;
                                        }
                                    } else {

                                        $_SESSION["error"] = "Mot de passe invalide, le mot de passe doit contenir au moins 8 caractères";
                                        header("location: ../public/register.php");
                                        exit;
                                    }
                                } else {

                                    $_SESSION["error"] = "CIN déjà utilisé";
                                    header("location: ../public/register.php");
                                    exit;
                                }
                            } else {

                                $_SESSION["error"] = "CIN invalide";
                                header("location: ../public/register.php");
                                exit;
                            }
                        } else {

                            $_SESSION["error"] = "Adresse invalide";
                            header("location: ../public/register.php");
                            exit;
                        }
                    } else {

                        $_SESSION["error"] = "Téléphone invalide";
                        header("location: ../public/register.php");
                        exit;
                    }
                } else {

                    $_SESSION["error"] = "Email déjà utilisé";
                    header("location: ../public/register.php");
                    exit;
                }
            } else {

                $_SESSION["error"] = "Email invalide";
                header("location: ../public/register.php");
                exit;
            }
        } else {

            $_SESSION["error"] = "Nom invalide";
            header("location: ../public/register.php");
            exit;
        }
    } else {

        $_SESSION["error"] = "Prénom invalide";
        header("location: ../public/register.php");
        exit;
    }
} else {

    header("location: ../public/register.php");
    exit;
}
