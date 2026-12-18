<?php
require_once "../config/connexion.php";

$message     = "";
$nom_filiere = "";

if (isset($_POST["ajouter"])) {

    $nom_filiere = trim($_POST["nom_filiere"]);

    if ($nom_filiere == "") {
        $message = "Erreur : le nom de la filière est obligatoire.";
    } else {
        $requete = "INSERT INTO filieres (nom_filiere) VALUES (?)";
        $stmt    = mysqli_prepare($conn, $requete);

        if (!$stmt) {
            die("Erreur de préparation : " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "s", $nom_filiere);

        if (mysqli_stmt_execute($stmt)) {
            $message     = "Filière ajoutée avec succès.";
            $nom_filiere = "";
        } else {
            $message = "Erreur lors de l'ajout : " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}

$racine     = "../";
$titre_page = "Ajouter une filière";
require_once $racine . "includes/header.php";
?>

<h1>Ajouter une filière</h1>

<?php afficher_message($message); ?>

<form method="post" action="" class="formulaire">
    <p>
        <label for="nom_filiere">Nom de la filière :</label>
        <input type="text" id="nom_filiere" name="nom_filiere" maxlength="100"
               value="<?php echo htmlspecialchars($nom_filiere); ?>">
    </p>

    <button type="submit" name="ajouter" class="btn btn-ajouter">Ajouter</button>
    <a class="btn btn-annuler" href="afficher.php">Annuler</a>
</form>

<?php
require_once $racine . "includes/footer.php";
mysqli_close($conn);
?>