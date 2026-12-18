<?php
require_once "../config/connexion.php";

$message = "";

// 1. Récupérer et vérifier l'identifiant passé dans l'adresse
if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Identifiant invalide.");
}
$id = (int) $_GET["id"];

// 2. Traitement du formulaire (mise à jour)
if (isset($_POST["modifier"])) {

    $nom_niveau = trim($_POST["nom_niveau"]);

    if ($nom_niveau == "") {
        $message = "Erreur : le nom du niveau est obligatoire.";
    } else {
        $requete = "UPDATE niveaux SET nom_niveau = ? WHERE id_niveau = ?";
        $stmt    = mysqli_prepare($conn, $requete);

        if (!$stmt) {
            die("Erreur de préparation : " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "si", $nom_niveau, $id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Niveau modifié avec succès.";
        } else {
            $message = "Erreur lors de la modification : " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}

// 3. Charger le niveau pour remplir le formulaire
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

$racine     = "../";
$titre_page = "Modifier un niveau";
require_once $racine . "includes/header.php";
?>

<h1>Modifier un niveau</h1>

<?php afficher_message($message); ?>

<form method="post" action="" class="formulaire">
    <p>
        <label for="nom_niveau">Nom du niveau :</label>
        <input type="text" id="nom_niveau" name="nom_niveau" maxlength="10"
               value="<?php echo htmlspecialchars($niveau["nom_niveau"]); ?>">
    </p>

    <button type="submit" name="modifier" class="btn btn-modifier">Enregistrer</button>
    <a class="btn btn-annuler" href="afficher.php">Retour à la liste</a>
</form>

<?php
require_once $racine . "includes/footer.php";
mysqli_close($conn);
?>