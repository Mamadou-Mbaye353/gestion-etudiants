<?php
require_once "../config/connexion.php";

$message  = "";
$supprime = false;

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Identifiant invalide.");
}
$id = (int) $_GET["id"];

$requete = "SELECT nom_filiere FROM filieres WHERE id_filiere = ?";
$stmt    = mysqli_prepare($conn, $requete);

if (!$stmt) {
    die("Erreur de préparation : " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$filiere  = mysqli_fetch_assoc($resultat);
mysqli_stmt_close($stmt);

if (!$filiere) {
    die("Filière introuvable.");
}

if (isset($_POST["confirmer"])) {

    $requete = "SELECT COUNT(*) AS total FROM etudiants WHERE id_filiere = ?";
    $stmt    = mysqli_prepare($conn, $requete);

    if (!$stmt) {
        die("Erreur de préparation : " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultat = mysqli_stmt_get_result($stmt);
    $ligne    = mysqli_fetch_assoc($resultat);
    $total    = $ligne["total"];
    mysqli_stmt_close($stmt);

    if ($total > 0) {
        $message = "Suppression impossible : " . $total
                 . " étudiant(s) sont rattachés à cette filière.";
    } else {
        $requete = "DELETE FROM filieres WHERE id_filiere = ?";
        $stmt    = mysqli_prepare($conn, $requete);

        if (!$stmt) {
            die("Erreur de préparation : " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            $supprime = true;
            $message  = "Filière supprimée avec succès.";
        } else {
            $message = "Erreur lors de la suppression : " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}

$racine     = "../";
$titre_page = "Supprimer une filière";
require_once $racine . "includes/header.php";
?>

<h1>Supprimer une filière</h1>

<?php afficher_message($message); ?>

<?php if (!$supprime) { ?>
    <p>Voulez-vous vraiment supprimer la filière
       <strong><?php echo htmlspecialchars($filiere["nom_filiere"]); ?></strong> ?</p>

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