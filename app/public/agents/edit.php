
<?php
include "../includes/header.php";
include("../config.php");

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM agent WHERE idAgent=$id")->fetch_assoc();

if ($_POST) {
    $conn->query("UPDATE agent SET
        nom='{$_POST['nom']}',
        prenom='{$_POST['prenom']}',
        fonction='{$_POST['fonction']}',
        email='{$_POST['email']}',
        telephone='{$_POST['telephone']}',
        date_embauche='{$_POST['date_embauche']}'
        WHERE idAgent=$id");

    header("Location: index.php");
}

// Vérifier si l'idAgent est passé
$idAgent = $_GET['id'] ?? null;
if (!$idAgent) {
    echo "<p class='text-danger'>Aucun agent sélectionné.</p>";
    include(__DIR__ . "/../includes/footer.php");
    exit;
}

// Récupérer l'agent depuis la DB
$stmt = $conn->prepare("SELECT * FROM agent WHERE idAgent = ?");
$stmt->bind_param("i", $idAgent);
$stmt->execute();
$result = $stmt->get_result();
$agent = $result->fetch_assoc();

if (!$agent) {
    echo "<p class='text-danger'>Agent introuvable.</p>";
    include(__DIR__ . "/../includes/footer.php");
    exit;
}
?>

<div class="container my-5">
    <h2 class="mb-4 text-center">Modifier Agent</h2>

    <form action="update.php" method="POST" class="needs-validation" novalidate>
        <!-- Hidden ID -->
        <input type="hidden" name="idAgent" value="<?= $agent['idAgent'] ?>">

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?= $agent['nom'] ?>" required>
                <div class="invalid-feedback">Veuillez entrer le nom.</div>
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" value="<?= $agent['prenom'] ?>" required>
                <div class="invalid-feedback">Veuillez entrer le prénom.</div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="fonction" class="form-label">Fonction</label>
                <input type="text" class="form-control" id="fonction" name="fonction" value="<?= $agent['fonction'] ?>">
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= $agent['email'] ?>">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="text" class="form-control" id="telephone" name="telephone" value="<?= $agent['telephone'] ?>">
            </div>
            <div class="col-md-6">
                <label for="date_embauche" class="form-label">Date d'embauche</label>
                <input type="date" class="form-control" id="date_embauche" name="date_embauche" value="<?= $agent['date_embauche'] ?>">
            </div>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-warning btn-lg">Modifier Affectation</button>
            <a href="index.php" class="btn btn-secondary btn-lg">Annuler</a>
        </div>

<?php include "../includes/footer.php"; ?>
