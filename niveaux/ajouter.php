<?php
require_once "../config/connexion.php";

$message    = "";
$nom_niveau = "";

// Ce bloc s'exécute seulement quand le formulaire a été envoyé
if (isset($_POST["ajouter"])) {

    $nom_niveau = trim($_POST["nom_niveau"]);

    if ($nom_niveau == "") {
        $message = "Erreur : le nom du niveau est obligatoire.";
    } else {
        $requete = "INSERT INTO niveaux (nom_niveau) VALUES (?)";
        $stmt    = mysqli_prepare($conn, $requete);

        if (!$stmt) {
            die("Erreur de préparation : " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "s", $nom_niveau);

        if (mysqli_stmt_execute($stmt)) {
            $message    = "Niveau ajouté avec succès.";
            $nom_niveau = "";
        } else {
            $message = "Erreur lors de l'ajout : " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}

$racine     = "../";
$titre_page = "Ajouter un niveau";
require_once $racine . "includes/header.php";
?>

<h1>Ajouter un niveau</h1>

<?php afficher_message($message); ?>

<form method="post" action="" class="formulaire">
    <p>
        <label for="nom_niveau">Nom du niveau :</label>
        <input type="text" id="nom_niveau" name="nom_niveau" maxlength="10"
               value="<?php echo htmlspecialchars($nom_niveau); ?>">
    </p>

    <button type="submit" name="ajouter" class="btn btn-ajouter">Ajouter</button>
    <a class="btn btn-annuler" href="afficher.php">Annuler</a>
</form>


<?php
require_once $racine . "includes/footer.php";
mysqli_close($conn);
?>