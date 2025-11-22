<?php

$con = mysqli_connect("localhost","root","","gestion_courriel");
            // "nom du server", "utilisateur" , "mot de passe", "nom de la base de donnéee"
if(!$con){
    die('Connection Failed'. mysqli_connect_error());
}
