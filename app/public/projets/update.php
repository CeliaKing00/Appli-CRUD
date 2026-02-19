
<?php
include(__DIR__ . "/../config.php");

$idProjet = $_POST['idProjet'];
$nomProjet = $_POST['nomProjet'];
$description = $_POST['description'];
$date_debut = $_POST['date_debut'];
$date_fin = $_POST['date_fin'];
$budget = $_POST['budget'];
$statut = $_POST['statut'];
$idType = $_POST['idType'];

$stmt = $conn->prepare("UPDATE projet SET nomProjet=?, description=?, date_debut=?, date_fin=?, budget=?, statut=?, idType=? WHERE idProjet=?");
$stmt->bind_param("ssssdsii", $nomProjet, $description, $date_debut, $date_fin, $budget, $statut, $idType, $idProjet);
$stmt->execute();

header("Location: index.php");
exit;
