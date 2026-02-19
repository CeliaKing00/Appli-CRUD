<?php
include "../config.php";

$idType = $_GET['idType'] ?? null;

if ($idType) {
    // Vérifier si le type existe
    $check = $conn->prepare("SELECT * FROM type_projet WHERE idType = ?");
    $check->bind_param("i", $idType);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Vérifier s'il y a des projets liés
        $projects = $conn->prepare("SELECT idProjet FROM projet WHERE idType = ?");
        $projects->bind_param("i", $idType);
        $projects->execute();
        $resProj = $projects->get_result();

        if ($resProj->num_rows > 0) {
            // Supprimer les affectations et projets liés
            while ($proj = $resProj->fetch_assoc()) {
                $idP = $proj['idProjet'];
                $stmt = $conn->prepare("DELETE FROM travailler WHERE idProjet = ?");
                $stmt->bind_param("i", $idP);
                $stmt->execute();

                $stmt = $conn->prepare("DELETE FROM projet WHERE idProjet = ?");
                $stmt->bind_param("i", $idP);
                $stmt->execute();
            }
        }

        // Supprimer le type
        $stmt = $conn->prepare("DELETE FROM type_projet WHERE idType = ?");
        $stmt->bind_param("i", $idType);
        $stmt->execute();

        $_SESSION['success'] = "Type de projet supprimé avec succès !";
    } else {
        $_SESSION['error'] = "Type de projet introuvable.";
    }
} else {
    $_SESSION['error'] = "ID du type manquant.";
}

header("Location: index.php");
exit;
