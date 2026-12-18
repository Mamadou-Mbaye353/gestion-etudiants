<?php
require_once "../config/connexion.php";

$message = "";

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Identifiant invalide.");
}
$id = (int) $_GET["id"];

if (isset($_POST["modifier"])) {

    $nom_filiere = trim($_POST["nom_filiere"]);

    if ($nom_filiere == "") {
        $message = "Erreur : le nom de la filière est obligatoire.";
    } else {
        $requete = "UPDATE filieres SET nom_filiere = ? WHERE id_filiere = ?";
        $stmt    = mysqli_prepare($conn, $requete);

        if (!$stmt) {
            die("Erreur de préparation : " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "si", $nom_filiere, $id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Filière modifiée avec succès.";
        } else {
            $message = "Erreur lors de la modification : " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}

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

$racine     = "../";
$titre_page = "Modifier une filière";
require_once $racine . "includes/header.php";
?>

<h1>Modifier une filière</h1>

<?php afficher_message($message); ?>

<form method="post" action="" class="formulaire">
    <p>
        <label for="nom_filiere">Nom de la filière :</label>
        <input type="text" id="nom_filiere" name="nom_filiere" maxlength="100"
               value="<?php echo htmlspecialchars($filiere["nom_filiere"]); ?>">
    </p>

    <button type="submit" name="modifier" class="btn btn-modifier">Enregistrer</button>
    <a class="btn btn-annuler" href="afficher.php">Retour à la liste</a>
</form>

<?php
require_once $racine . "includes/footer.php";
mysqli_close($conn);
?>