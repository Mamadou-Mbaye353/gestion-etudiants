<?php
require_once "../config/connexion.php";

$requete = "SELECT e.matricule, e.nom, e.prenom, e.date_naissance, e.email,
                   f.nom_filiere, n.nom_niveau
            FROM etudiants e
            INNER JOIN filieres f ON e.id_filiere = f.id_filiere
            INNER JOIN niveaux  n ON e.id_niveau  = n.id_niveau
            ORDER BY e.nom, e.prenom";

$resultat = mysqli_query($conn, $requete);

if (!$resultat) {
    die("Erreur SQL : " . mysqli_error($conn));
}

$racine     = "../";
$titre_page = "Liste des étudiants";
require_once $racine . "includes/header.php";
?>

<h1>Liste des étudiants</h1>

<p><a class="btn btn-ajouter" href="ajouter.php">Ajouter un étudiant</a></p>

<?php if (mysqli_num_rows($resultat) == 0) { ?>

    <p>Aucun étudiant enregistré.</p>

<?php } else { ?>

    <table class="tableau">
        <tr>
            <th>Matricule</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date de naissance</th>
            <th>Email</th>
            <th>Filière</th>
            <th>Niveau</th>
            <th>Actions</th>
        </tr>

        <?php while ($ligne = mysqli_fetch_assoc($resultat)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($ligne["matricule"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["nom"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["prenom"]); ?></td>
            <td><?php echo date("d/m/Y", strtotime($ligne["date_naissance"])); ?></td>
            <td><?php echo htmlspecialchars($ligne["email"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["nom_filiere"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["nom_niveau"]); ?></td>
            <td>
                <a class="btn btn-modifier btn-petit"
                   href="modifier.php?matricule=<?php echo urlencode($ligne["matricule"]); ?>">Modifier</a>
                <a class="btn btn-supprimer btn-petit"
                   href="supprimer.php?matricule=<?php echo urlencode($ligne["matricule"]); ?>">Supprimer</a>
            </td>
        </tr>
        <?php } ?>

    </table>

<?php } ?>

<?php
require_once $racine . "includes/footer.php";
mysqli_close($conn);
?>