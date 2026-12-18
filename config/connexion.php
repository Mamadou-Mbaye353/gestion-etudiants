<?php
// Mode "classique" : MySQLi ne lance pas d'exception,
// il renvoie false en cas d'erreur et c'est nous qui la gérons
mysqli_report(MYSQLI_REPORT_OFF);

// Paramètres de connexion
$serveur      = "localhost";
$utilisateur  = "root";
$mot_de_passe = "";
$base         = "gestion_etudiants";

// Ouverture de la connexion avec MySQL
$conn = mysqli_connect($serveur, $utilisateur, $mot_de_passe, $base);

// Vérification : si la connexion a échoué, on arrête tout
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Pour bien gérer les accents
mysqli_set_charset($conn, "utf8mb4");