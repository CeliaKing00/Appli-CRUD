<?php
include "../config.php";

// Récupérer l'ID du projet depuis l'URL
$idProjet = $_GET['idProjet'] ?? null;

if ($idProjet) {
    // Vérifier que le projet existe
    $check = $conn->prepare("SELECT * FROM projet WHERE idProjet = ?");
    $check->bind_param("i", $idProjet);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // 1️⃣ Supprimer d'abord les affectations liées
        $stmt = $conn->prepare("DELETE FROM travailler WHERE idProjet = ?");
        $stmt->bind_param("i", $idProjet);
        $stmt->execute();

        // 2️⃣ Supprimer le projet
        $stmt = $conn->prepare("DELETE FROM projet WHERE idProjet = ?");
        $stmt->bind_param("i", $idProjet);
        $stmt->execute();

        // Message de succès
        $_SESSION['success'] = "Projet supprimé avec succès !";
    } else {
        $_SESSION['error'] = "Projet introuvable.";
    }
} else {
    $_SESSION['error'] = "ID du projet manquant.";
}

// Redirection vers la liste des projets
header("Location: index.php");
exit;
