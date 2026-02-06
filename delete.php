<?php
// Indispensable pour récupérer $data et la fonction sauvegarderTaches
include 'config.php';

// On vérifie qu'un ID est bien passé dans l'URL
if (isset($_GET['id'])) {
    $id_a_supprimer = $_GET['id'];

    // On filtre le tableau pour garder tout SAUF la tâche qui a cet ID
    // On utilise array_filter avec une fonction anonyme
    $data = array_filter($data, function($tache) use ($id_a_supprimer) {
        return $tache['id'] !== $id_a_supprimer;
    });

    // On sauvegarde le nouveau tableau (array_values réindexe les clés 0, 1, 2...)
    sauvegarderTaches ($file, array_values($data));
}

// On redirige vers l'accueil
header("Location: index.php");
exit();
?>