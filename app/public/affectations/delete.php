<?php
include "../config.php";

// Récupérer les IDs de l'affectation
$idAgent = $_GET['idAgent'] ?? null;
$idProjet = $_GET['idProjet'] ?? null;

if ($idAgent && $idProjet) {
    // Vérifier si l'affectation existe
    $check = $conn->prepare("SELECT * FROM travailler WHERE idAgent = ? AND idProjet = ?");
    $check->bind_param("ii", $idAgent, $idProjet);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("DELETE FROM travailler WHERE idAgent = ? AND idProjet = ?");
        $stmt->bind_param("ii", $idAgent, $idProjet);
        $stmt->execute();

        $_SESSION['success'] = "Affectation supprimée avec succès !";
    } else {
        $_SESSION['error'] = "Affectation introuvable.";
    }
} else {
    $_SESSION['error'] = "IDs manquants pour l'affectation.";
}

header("Location: index.php");
exit;
