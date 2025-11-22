<?php
session_start();
require 'dbcon.php';


if (isset($_POST['envoi'])) {
    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($con, $_POST['confirm_password']);

    // Vérification si l'utilisateur existe déjà
    $check_query = "SELECT * FROM user WHERE nom = '$nom' OR email = '$email'";
    $check_query_run = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        $_SESSION['message'] = "Ce nom d'utilisateur existe déjà.";
        $_SESSION['message_type'] = "danger";
        header('Location: inscription.php');
        exit();
    }

    // Vérification de la correspondance des mots de passe
    if ($password !== $confirm_password) {
        $_SESSION['message'] = "Les mots de passe ne correspondent pas.";
        $_SESSION['message_type'] = "danger";
        header('Location: inscription.php');
        exit();
    }

    // Vérification d'une adresse e-mail valide
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Adresse e-mail invalide.";
        $_SESSION['message_type'] = "danger";
        header('Location: inscription.php');
        exit();
    }

    // Hachage du mot de passe
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insertion dans la base de données
    $query = "INSERT INTO user (nom, email, password, role) 
              VALUES ('$nom', '$email', '$hashed_password', 'Utilisateur')";

    if (mysqli_query($con, $query)) {
        $_SESSION['message'] = "Inscription réussie. Vous pouvez vous connecter.";
        $_SESSION['message_type'] = "success";
        header('Location: index.php');
        exit();
    } else {
        $_SESSION['message'] = "Erreur lors de l'inscription. Veuillez réessayer.";
        $_SESSION['message_type'] = "danger";
        header('Location: inscription.php');
        exit();
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Responsive Admin & Dashboard Template based on Bootstrap 5">
    <meta name="author" content="AdminKit">
    <title>gestion_courriel</title>

    <link href="css/app.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>
    <main class="d-flex w-100">
        <div class="container d-flex flex-column">
            <div class="row vh-100">
                <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto d-table h-100">
                    <div class="d-table-cell align-middle">
                        <div class="text-center mt-4">
                            <p class="lead"><img src="assets\img\favicon\monlogo.png" alt=""></p>
                            <h1 class="h2">INSCRIPTION</h1>
                            <?php if (isset($_SESSION['message'])): ?>
                                <div class="alert alert-<?= $_SESSION['message_type']; ?>" role="alert">
                                    <?= $_SESSION['message']; ?>
                                </div>
                                <?php unset($_SESSION['message']);
                                unset($_SESSION['message_type']); ?>
                            <?php endif; ?>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <div class="m-sm-3">
                                    <form action="" method="POST">
                                        <div class="mb-3">
                                            <label class="form-label">NOM</label>
                                            <input class="form-control form-control-lg" type="nom" name="nom"
                                                autocomplete="nom" placeholder="Entrer votre Nom" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">EMAIL</label>
                                            <input class="form-control form-control-lg" type="email" name="email"
                                                autocomplete="email" placeholder="Entrer votre Email" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">MOT DE PASSE</label>
                                            <input class="form-control form-control-lg" type="password" name="password"
                                                placeholder="Entrer votre mot de passe" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">CONFIRMER MOT DE PASSE</label>
                                            <input class="form-control form-control-lg" type="password"
                                                name="confirm_password" placeholder="Confirmer votre mot de passe"
                                                required>
                                        </div>
                                        <!-- <div class="mb-3">
                                            <div class="g-recaptcha" data-sitekey="6Lcy93UqAAAAAPtW5OAFQ3eDGcRxYCNvhFHr5CG3"></div>
                                        </div> -->
                                        <div class="d-grid gap-2 mt-3">
                                            <button type="submit" name="envoi"
                                                class="btn btn-lg btn-primary">Connexion</button>
                                        </div>
                                        <br>
                                        <div class="mb-3">
                                            <a href="index.php">J'ai un compte</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="static/js/app.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form');
            const recaptchaResponse = document.querySelector('[name="g-recaptcha-response"]');
            form.addEventListener('submit', function (event) {
                if (recaptchaResponse.value === '') {
                    event.preventDefault();
                    alert('Veuillez cocher la case reCAPTCHA.');
                }
            });
        });
    </script>

    <script>
        setInterval(function () {
            fetch('fetch_new_connections.php') // Un fichier PHP qui retourne les connexions récentes
                .then(response => response.json())
                .then(data => {
                    if (data.new_connections.length > 0) {
                        data.new_connections.forEach(connection

                            => {
                            alert(`Nouvelle connexion détectée :
                            IP : ${connection.ip_address}
                            Appareil : ${connection.device_name}
                            Heure : ${connection.login_time}`);
                        });
                    }
                })
                .catch(err => console.error('Erreur lors de la vérification des connexions:', err));
        }, 10000); // Vérifie toutes les 10 secondes
    </script>
</body>

</html>