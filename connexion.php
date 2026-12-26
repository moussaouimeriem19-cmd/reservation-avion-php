<?php
// 1. Paramètres de connexion (réseau / port / BDD)
$serveur = "localhost";
$port    = "3306";
$bdd     = "reservation_avion";
$user    = "root";
$mdp     = "";

// 2. Ouverture de la connexion à MySQL
$conn = mysqli_connect($serveur, $user, $mdp, $bdd, $port);

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");
?>