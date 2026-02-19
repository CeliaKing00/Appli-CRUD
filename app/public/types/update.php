
<?php
include(__DIR__ . "/../config.php");

$idType = $_POST['idType'];
$libelle_type = $_POST['libelle_type'];
$description_type = $_POST['description_type'];

$stmt = $conn->prepare("UPDATE type_projet SET libelle_type=?, description_type=? WHERE idType=?");
$stmt->bind_param("ssi", $libelle_type, $description_type, $idType);
$stmt->execute();

header("Location: index.php");
exit;
