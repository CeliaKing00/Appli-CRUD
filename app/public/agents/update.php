
<?php
include(__DIR__ . "/../config.php");

$idAgent = $_POST['idAgent'] ?? null;
$nom = $_POST['nom'] ?? '';
$prenom = $_POST['prenom'] ?? '';
$fonction = $_POST['fonction'] ?? '';
$email = $_POST['email'] ?? '';
$telephone = $_POST['telephone'] ?? '';
$date_embauche = $_POST['date_embauche'] ?? '';

if ($idAgent) {
    $stmt = $conn->prepare("UPDATE agent SET nom=?, prenom=?, fonction=?, email=?, telephone=?, date_embauche=? WHERE idAgent=?");
    $stmt->bind_param("ssssssi", $nom, $prenom, $fonction, $email, $telephone, $date_embauche, $idAgent);
    $stmt->execute();
}

header("Location: index.php"); // Retour à la liste
exit;
