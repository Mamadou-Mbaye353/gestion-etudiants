<?php
require_once "config/connexion.php";

// Renvoie le nombre trouvé par une requête de type COUNT(*) AS total
function compter($conn, $requete) {
    $resultat = mysqli_query($conn, $requete);

    if (!$resultat) {
        die("Erreur SQL : " . mysqli_error($conn));
    }

    $ligne = mysqli_fetch_assoc($resultat);
    return $ligne["total"];
}

$nb_etudiants = compter($conn, "SELECT COUNT(*) AS total FROM etudiants");
$nb_filieres  = compter($conn, "SELECT COUNT(*) AS total FROM filieres");
$nb_niveaux   = compter($conn, "SELECT COUNT(*) AS total FROM niveaux");

$racine     = "";
$titre_page = "Accueil";
require_once $racine . "includes/header.php";
?>

<h1>Tableau de bord</h1>
<p>Gérez les étudiants, les filières et les niveaux de l'établissement.</p>

<div class="cartes">
    <a class="carte" href="etudiants/afficher.php">
        <span class="nombre"><?php echo $nb_etudiants; ?></span>
        <span class="libelle">Étudiants</span>
    </a>
    <a class="carte" href="filieres/afficher.php">
        <span class="nombre"><?php echo $nb_filieres; ?></span>
        <span class="libelle">Filières</span>
    </a>
    <a class="carte" href="niveaux/afficher.php">
        <span class="nombre"><?php echo $nb_niveaux; ?></span>
        <span class="libelle">Niveaux</span>
    </a>
</div>

<?php
require_once $racine . "includes/footer.php";
mysqli_close($conn);
?>