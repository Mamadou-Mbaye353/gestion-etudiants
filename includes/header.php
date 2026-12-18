<?php
// Affiche un message de succès (vert) ou d'erreur (rouge)
function afficher_message($message) {
    if ($message == "") {
        return;
    }

    if (strpos($message, "succès") !== false) {
        $classe = "message-succes";
    } else {
        $classe = "message-erreur";
    }

    echo '<p class="message ' . $classe . '">' . htmlspecialchars($message) . '</p>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($titre_page); ?> - Gestion des étudiants</title>
    <link rel="stylesheet" href="<?php echo $racine; ?>css/style.css">
</head>
<body>

<header class="entete">
    <div class="conteneur">
        <a class="logo" href="<?php echo $racine; ?>index.php">Gestion des étudiants</a>
        <nav>
            <a href="<?php echo $racine; ?>index.php">Accueil</a>
            <a href="<?php echo $racine; ?>etudiants/afficher.php">Étudiants</a>
            <a href="<?php echo $racine; ?>filieres/afficher.php">Filières</a>
            <a href="<?php echo $racine; ?>niveaux/afficher.php">Niveaux</a>
        </nav>
    </div>
</header>

<main class="conteneur">