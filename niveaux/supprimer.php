<?php
require_once "../config/connexion.php";

$message  = "";
$supprime = false;

// 1. Vérifier l'identifiant
if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Identifiant invalide.");
}
$id = (int) $_GET["id"];

// 2. Charger le niveau (pour afficher son nom dans la confirmation)
$requete = "SELECT nom_niveau FROM niveaux WHERE id_niveau = ?";
$stmt    = mysqli_prepare($conn, $requete);

if (!$stmt) {
    die("Erreur de préparation : " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultat = mysqli_stmt_get_result($stmt);
$niveau   = mysqli_fetch_assoc($resultat);
mysqli_stmt_close($stmt);

if (!$niveau) {
    die("Niveau introuvable.");
}

// 3. Traitement après confirmation
if (isset($_POST["confirmer"])) {

    // 3a. Combien d'étudiants utilisent ce niveau ?
    $requete = "SELECT COUNT(*) AS total FROM etudiants WHERE id_niveau = ?";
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
        // 3b. Niveau utilisé : suppression refusée
        $message = "Suppression impossible : " . $total
                 . " étudiant(s) sont rattachés à ce niveau.";
    } else {
        // 3c. Niveau libre : on peut supprimer
        $requete = "DELETE FROM niveaux WHERE id_niveau = ?";
        $stmt    = mysqli_prepare($conn, $requete);

        if (!$stmt) {
            die("Erreur de préparation : " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            $supprime = true;
            $message  = "Niveau supprimé avec succès.";
        } else {
            $message = "Erreur lors de la suppression : " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}

$racine     = "../";
$titre_page = "Supprimer un niveau";
require_once $racine . "includes/header.php";
?>

<h1>Supprimer un niveau</h1>

<?php afficher_message($message); ?>

<?php if (!$supprime) { ?>
    <p>Voulez-vous vraiment supprimer le niveau
       <strong><?php echo htmlspecialchars($niveau["nom_niveau"]); ?></strong> ?</p>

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