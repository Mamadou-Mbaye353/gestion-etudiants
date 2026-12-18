<?php
require_once "../config/connexion.php";

$requete  = "SELECT id_filiere, nom_filiere FROM filieres ORDER BY id_filiere";
$resultat = mysqli_query($conn, $requete);

if (!$resultat) {
    die("Erreur SQL : " . mysqli_error($conn));
}

$racine     = "../";
$titre_page = "Liste des filières";
require_once $racine . "includes/header.php";
?>

<h1>Liste des filières</h1>

<p><a class="btn btn-ajouter" href="ajouter.php">Ajouter une filière</a></p>

<?php if (mysqli_num_rows($resultat) == 0) { ?>

    <p>Aucune filière enregistrée.</p>

<?php } else { ?>

    <table class="tableau">
        <tr>
            <th>ID</th>
            <th>Filière</th>
            <th>Actions</th>
        </tr>

        <?php while ($ligne = mysqli_fetch_assoc($resultat)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($ligne["id_filiere"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["nom_filiere"]); ?></td>
            <td>
                <a class="btn btn-modifier btn-petit"
                   href="modifier.php?id=<?php echo $ligne["id_filiere"]; ?>">Modifier</a>
                <a class="btn btn-supprimer btn-petit"
                   href="supprimer.php?id=<?php echo $ligne["id_filiere"]; ?>">Supprimer</a>
            </td>
        </tr>
        <?php } ?>

    </table>

<?php } ?>

<?php
require_once $racine . "includes/footer.php";
mysqli_close($conn);
?>