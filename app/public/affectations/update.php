
<?php
include(__DIR__ . "/../config.php");

$idAgentOld = $_POST['idAgentOld'];
$idProjetOld = $_POST['idProjetOld'];
$idAgent = $_POST['idAgent'];
$idProjet = $_POST['idProjet'];
$role = $_POST['role'];
$date_affectation = $_POST['date_affectation'];
$numT = $_POST['numT'];

$stmt = $conn->prepare("UPDATE travailler SET idAgent=?, idProjet=?, role=?, date_affectation=?, numT=? WHERE idAgent=? AND idProjet=?");
$stmt->bind_param("iisiiii", $idAgent, $idProjet, $role, $date_affectation, $numT, $idAgentOld, $idProjetOld);
$stmt->execute();

header("Location: index.php");
exit;
