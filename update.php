<?php
// On inclut la configuration pour accéder à $data et aux fonctions
include 'config.php';

// On vérifie si l'ID est bien présent dans l'URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $trouve = false;

    // On parcourt les tâches pour trouver celle qui correspond à l'ID
    foreach ($data as &$tache) {
        if ($tache['id'] == $id) {
            $trouve = true;
            
            // Logique de changement de statut circulaire
            // À faire -> En cours -> Terminée -> À faire
            if ($tache['statut'] === "à faire") {
                $tache['statut'] = "en cours";
            } elseif ($tache['statut'] === "en cours") {
                $tache['statut'] = "terminée";
            } else {
                $tache['statut'] = "à faire";
            }
            break; // On a trouvé la tâche, on arrête la boucle
        }
    }

    // Si on a modifié quelque chose, on enregistre dans le fichier JSON
    if ($trouve) {
        sauvegarderTaches($file, $data);
    }
}

// On redirige vers la page d'accueil pour voir le changement
header("Location: index.php");
exit();