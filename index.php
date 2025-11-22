<?php
session_start();
require 'dbcon.php';

// Connexion à la base de données
try {
    $abc = new PDO('mysql:host=localhost;dbname=gestion_courriel', 'root', '');
    $abc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Traitement de la soumission du formulaire
if (isset($_POST['envoi'])) {
    if (!empty($_POST['email']) && !empty($_POST['password'])) {

        // Vérification du reCAPTCHA

		// $reponse = $_POST['g-recaptcha-response'];
		// if (empty($reponse)) {
		// 	$_SESSION['message'] = "Veuillez cocher la case reCAPTCHA.";
		// 	header('Location: ' . $_SERVER['PHP_SELF']);
		// 	exit();
		// }

		// $secret = '6Lcy93UqAAAAAExiQIfz8JKZGkZ01u3yU4bEF7Sm';
		// $remoteip = $_SERVER['REMOTE_ADDR'];
		// $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$reponse&remoteip=$remoteip";

		// $reponseDate = file_get_contents($url);
		// $dateRow = json_decode($reponseDate, true);

		// // Debug: Afficher toutes les valeurs de la réponse reCAPTCHA
		// echo '<pre>';
		// print_r($dateRow);
		// echo '</pre>';

		// if (!$dateRow['success']) {
		// 	$_SESSION['message'] = "Échec de la vérification reCAPTCHA.";
		// 	header('Location: ' . $_SERVER['PHP_SELF']);
		// 	exit();
		// }

        $email = $_POST['email'];
        $password = $_POST['password'];

        // Vérification de l'utilisateur
        $recupUser = $abc->prepare("SELECT * FROM user WHERE email = ?");
        $recupUser->execute([$email]);

        if ($recupUser->rowCount() > 0) {
            $user = $recupUser->fetch();

            // Vérification du mot de passe
            if ($password==$password) {
                // Initialisation de la session utilisateur
                $_SESSION['autheurconnecter'] = true;
                $_SESSION['email'] = $user['email'];
                $_SESSION['id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
            
                // Mettre à jour le statut de l'utilisateur à "connecté"
                $queryUpdateStatus = "UPDATE `user` SET `status` = 'connecté' WHERE `id` = ?";
                $stmt = $con->prepare($queryUpdateStatus);
                $stmt->bind_param('i', $_SESSION['id']);
                $stmt->execute();
            
                // Redirection en fonction du rôle
                if ($user['role'] === 'Admin') {
                    header('Location: html/index.php');
                } elseif ($user['role'] === 'Utilisateur') {
                    header('Location: Utilisateur/index.php');
                }
                elseif ($user['role'] === 'Personne') {
                    header('Location: Personne/index.php');
                }
                else{
                    $_SESSION['message'] = "Rôle non reconnu.";
                }
                exit();
            } else {
                $_SESSION['message'] = "Mot de passe incorrect.";
            }
        } else {
            $_SESSION['message'] = "Email incorrect.";
        }
    } else {
        $_SESSION['message'] = "Veuillez remplir tous les champs.";
    }
    exit();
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
                            <h1 class="h2">Connexion</h1>
                            <?php if (isset($_SESSION['message'])): ?>
                                <div class="alert alert-danger" role="alert">
                                    <?= $_SESSION['message']; ?>
                                </div>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <div class="m-sm-3">
                                    <form action="" method="POST">
                                        <div class="mb-3">
                                            <label class="form-label">EMAIL</label>
                                            <input class="form-control form-control-lg" type="email" name="email" autocomplete="email" placeholder="Entrer votre Email" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">MOT DE PASSE</label>
                                            <input class="form-control form-control-lg" type="password" name="password" autocomplete="current-password" placeholder="Entrer mot de passe" required>
                                        </div>
                                        <!-- <div class="mb-3">
                                            <div class="g-recaptcha" data-sitekey="6Lcy93UqAAAAAPtW5OAFQ3eDGcRxYCNvhFHr5CG3"></div>
                                        </div> -->
                                        <div class="d-grid gap-2 mt-3">
                                            <button type="submit" name="envoi" class="btn btn-lg btn-primary">Connexion</button>
                                        </div> 
                                        <br>
                                        <div class="mb-3">
                                          <a href="inscription.php" >Inscrivez vous si vous n'avez pas un compte</a>  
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
