<?php
require_once "../config/connexion.php";

$message  = "";
$supprime = false;

// 1. Vérifier le matricule passé dans l'adresse
if (!isset($_GET["matricule"]) || trim($_GET["matricule"]) == "") {
    die("Matricule invalide.");
}
$matricule = trim($_GET["matricule"]);

// 2. Charger l'étudiant (pour afficher son nom dans la confirmation)
$requete = "SELECT nom, prenom FROM etudiants WHERE matricule = ?";
$stmt    = mysqli_prepare($conn, $requete);

if (!$stmt) {
    die("Erreur de préparation : " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $matricule);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$etudiant = mysqli_fetch_assoc($resultat);
mysqli_stmt_close($stmt);

if (!$etudiant) {
    die("Étudiant introuvable.");
}

// 3. Traitement après confirmation
if (isset($_POST["confirmer"])) {

    $requete = "DELETE FROM etudiants WHERE matricule = ?";
    $stmt    = mysqli_prepare($conn, $requete);

    if (!$stmt) {
        die("Erreur de préparation : " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $matricule);

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $supprime = true;
            $message  = "Étudiant supprimé avec succès.";
        } else {
            $message = "Aucun étudiant n'a été supprimé.";
        }
    } else {
        $message = "Erreur lors de la suppression : " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

$racine     = "../";
$titre_page = "Supprimer un étudiant";
require_once $racine . "includes/header.php";
?>

<h1>Supprimer un étudiant</h1>

<?php afficher_message($message); ?>

<?php if (!$supprime) { ?>
    <p>Voulez-vous vraiment supprimer l'étudiant
       <strong><?php echo htmlspecialchars($etudiant["prenom"] . " " . $etudiant["nom"]); ?></strong>
       (matricule <?php echo htmlspecialchars($matricule); ?>) ?</p>

    <form method="post" action="">
        <button type="submit" name="confirmer" class="btn btn-supprimer">Oui, supprimer</button>
        <a class="btn btn-annuler" href="afficher.php">Annuler</a>
    </form>
<?php } else { ?>
    <p><a class="btn btn-annuler" href="afficher.php">Retour à la liste</a></p>
<?php } ?>

<?php
require_once $racine . "includes/footer.php";
mysqli_close($conn);
?>