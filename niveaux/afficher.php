<?php
require_once "../config/connexion.php";

$requete  = "SELECT id_niveau, nom_niveau FROM niveaux ORDER BY id_niveau";
$resultat = mysqli_query($conn, $requete);

if (!$resultat) {
    die("Erreur SQL : " . mysqli_error($conn));
}

$racine     = "../";
$titre_page = "Liste des niveaux";
require_once $racine . "includes/header.php";
?>

<h1>Liste des niveaux</h1>

<p><a class="btn btn-ajouter" href="ajouter.php">Ajouter un niveau</a></p>

<?php if (mysqli_num_rows($resultat) == 0) { ?>

    <p>Aucun niveau enregistré.</p>

<?php } else { ?>

    <table class="tableau">
        <tr>
            <th>ID</th>
            <th>Niveau</th>
            <th>Actions</th>
        </tr>

        <?php while ($ligne = mysqli_fetch_assoc($resultat)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($ligne["id_niveau"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["nom_niveau"]); ?></td>
            <td>
                <a class="btn btn-modifier btn-petit"
                   href="modifier.php?id=<?php echo $ligne["id_niveau"]; ?>">Modifier</a>
                <a class="btn btn-supprimer btn-petit"
                   href="supprimer.php?id=<?php echo $ligne["id_niveau"]; ?>">Supprimer</a>
            </td>
        </tr>
        <?php } ?>

    </table>

<?php } ?>

<?php
require_once $racine . "includes/footer.php";
mysqli_close($conn);
?>