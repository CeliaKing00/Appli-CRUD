
<?php
include "../includes/header.php";
include("../config.php");

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM type_projet WHERE idType=$id")->fetch_assoc();

if ($_POST) {
    $conn->query("UPDATE type_projet SET
        libelle_type='{$_POST['libelle_type']}',
        description_type='{$_POST['description_type']}'
        WHERE idType=$id");

    header("Location: index.php");
}

$idType = $_GET['id'] ?? null;
if (!$idType) { echo "<p class='text-danger'>Type introuvable.</p>"; include(__DIR__ . "/../includes/footer.php"); exit; }

$stmt = $conn->prepare("SELECT * FROM type_projet WHERE idType = ?");
$stmt->bind_param("i", $idType);
$stmt->execute();
$result = $stmt->get_result();
$type = $result->fetch_assoc();
?>

<div class="container my-5">
    <h2 class="mb-4 text-center">Modifier Type de Projet</h2>
    <form action="update.php" method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="idType" value="<?= $type['idType'] ?>">

        <div class="mb-3">
            <label class="form-label">Libellé</label>
            <input type="text" class="form-control" name="libelle_type" value="<?= $type['libelle_type'] ?>" required>
            <div class="invalid-feedback">Veuillez entrer le libellé.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description_type" rows="3"><?= $type['description_type'] ?></textarea>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-warning btn-lg">Modifier Type</button>
            <a href="index.php" class="btn btn-secondary btn-lg">Annuler</a>
        </div>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
