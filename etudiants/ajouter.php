<?php
require_once "../config/connexion.php";

$message        = "";
$matricule      = "";
$nom            = "";
$prenom         = "";
$date_naissance = "";
$email          = "";
$id_filiere     = "";
$id_niveau      = "";

// Listes pour les menus déroulants
$res_filieres = mysqli_query($conn, "SELECT id_filiere, nom_filiere FROM filieres ORDER BY nom_filiere");
if (!$res_filieres) {
    die("Erreur SQL : " . mysqli_error($conn));
}

$res_niveaux = mysqli_query($conn, "SELECT id_niveau, nom_niveau FROM niveaux ORDER BY nom_niveau");
if (!$res_niveaux) {
    die("Erreur SQL : " . mysqli_error($conn));
}

// Traitement du formulaire
if (isset($_POST["ajouter"])) {

    $matricule      = trim($_POST["matricule"]);
    $nom            = trim($_POST["nom"]);
    $prenom         = trim($_POST["prenom"]);
    $date_naissance = trim($_POST["date_naissance"]);
    $email          = trim($_POST["email"]);
    $id_filiere     = $_POST["id_filiere"];
    $id_niveau      = $_POST["id_niveau"];

    $date_valide = false;
    $parties     = explode("-", $date_naissance);
    if (count($parties) == 3 && checkdate((int)$parties[1], (int)$parties[2], (int)$parties[0])) {
        $date_valide = true;
    }

    if ($matricule == "" || $nom == "" || $prenom == "" || $date_naissance == ""
        || $email == "" || $id_filiere == "" || $id_niveau == "") {
        $message = "Erreur : tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Erreur : l'adresse e-mail n'est pas valide.";
    } elseif (!$date_valide) {
        $message = "Erreur : la date de naissance n'est pas valide.";
    } elseif (!ctype_digit($id_filiere) || !ctype_digit($id_niveau)) {
        $message = "Erreur : filière ou niveau invalide.";
    } else {
        $filiere_num = (int) $id_filiere;
        $niveau_num  = (int) $id_niveau;

        $requete = "INSERT INTO etudiants
                    (matricule, nom, prenom, date_naissance, email, id_filiere, id_niveau)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $requete);

        if (!$stmt) {
            die("Erreur de préparation : " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "sssssii",
            $matricule, $nom, $prenom, $date_naissance, $email, $filiere_num, $niveau_num);

        if (mysqli_stmt_execute($stmt)) {
            $message        = "Étudiant ajouté avec succès.";
            $matricule      = "";
            $nom            = "";
            $prenom         = "";
            $date_naissance = "";
            $email          = "";
            $id_filiere     = "";
            $id_niveau      = "";
        } elseif (mysqli_stmt_errno($stmt) == 1062) {
            $message = "Erreur : ce matricule existe déjà.";
        } else {
            $message = "Erreur lors de l'ajout : " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}

$racine     = "../";
$titre_page = "Ajouter un étudiant";
require_once $racine . "includes/header.php";
?>

<h1>Ajouter un étudiant</h1>

<?php afficher_message($message); ?>

<form method="post" action="" class="formulaire">

    <p>
        <label for="matricule">Matricule :</label>
        <input type="text" id="matricule" name="matricule" maxlength="20"
               value="<?php echo htmlspecialchars($matricule); ?>">
    </p>

    <p>
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" maxlength="50"
               value="<?php echo htmlspecialchars($nom); ?>">
    </p>

    <p>
        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" maxlength="50"
               value="<?php echo htmlspecialchars($prenom); ?>">
    </p>

    <p>
        <label for="date_naissance">Date de naissance :</label>
        <input type="date" id="date_naissance" name="date_naissance"
               value="<?php echo htmlspecialchars($date_naissance); ?>">
    </p>

    <p>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" maxlength="100"
               value="<?php echo htmlspecialchars($email); ?>">
    </p>

    <p>
        <label for="id_filiere">Filière :</label>
        <select id="id_filiere" name="id_filiere">
            <option value="">-- Choisir une filière --</option>
            <?php while ($f = mysqli_fetch_assoc($res_filieres)) { ?>
                <option value="<?php echo $f["id_filiere"]; ?>"
                    <?php if ($id_filiere == $f["id_filiere"]) { echo "selected"; } ?>>
                    <?php echo htmlspecialchars($f["nom_filiere"]); ?>
                </option>
            <?php } ?>
        </select>
    </p>

    <p>
        <label for="id_niveau">Niveau :</label>
        <select id="id_niveau" name="id_niveau">
            <option value="">-- Choisir un niveau --</option>
            <?php while ($n = mysqli_fetch_assoc($res_niveaux)) { ?>
                <option value="<?php echo $n["id_niveau"]; ?>"
                    <?php if ($id_niveau == $n["id_niveau"]) { echo "selected"; } ?>>
                    <?php echo htmlspecialchars($n["nom_niveau"]); ?>
                </option>
            <?php } ?>
        </select>
    </p>

    <button type="submit" name="ajouter" class="btn btn-ajouter">Ajouter</button>
    <a class="btn btn-annuler" href="afficher.php">Annuler</a>

</form>

<?php
require_once $racine . "includes/footer.php";
mysqli_close($conn);
?>