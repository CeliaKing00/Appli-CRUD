<?php
include "../includes/header.php";
include "../config.php";

$idProjet = $_GET['id'] ?? null;
if (!$idProjet) {
    echo "<p class='text-danger'>Projet introuvable.</p>";
    include "../includes/footer.php";
    exit;
}

// Récupérer le projet
$stmt = $conn->prepare("SELECT * FROM projet WHERE idProjet = ?");
$stmt->bind_param("i", $idProjet);
$stmt->execute();
$result = $stmt->get_result();
$projet = $result->fetch_assoc();

// Récupérer tous les types
$types = $conn->query("SELECT * FROM type_projet");
?>

<div class="container my-5">
    <h2 class="mb-4 text-center">Modifier Projet</h2>
    <form action="update.php" method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="idProjet" value="<?= $projet['idProjet'] ?>">

        <div class="mb-3">
            <label>Nom Projet</label>
            <input type="text" class="form-control" name="nomProjet" value="<?= $projet['nomProjet'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea class="form-control" name="description"><?= $projet['description'] ?></textarea>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Date Début</label>
                <input type="date" class="form-control" name="date_debut" value="<?= $projet['date_debut'] ?>">
            </div>
            <div class="col-md-4">
                <label>Date Fin</label>
                <input type="date" class="form-control" name="date_fin" value="<?= $projet['date_fin'] ?>">
            </div>
            <div class="col-md-4">
                <label>Budget</label>
                <input type="number" class="form-control" name="budget" value="<?= $projet['budget'] ?>">
            </div>
        </div>

        <div class="mb-3">
            <label>Statut</label>
            <input type="text" class="form-control" name="statut" value="<?= $projet['statut'] ?>">
        </div>

        <div class="mb-3">
            <label>Type de Projet</label>
            <select class="form-select" name="idType" required>
                <?php while($type = $types->fetch_assoc()): ?>
                    <option value="<?= $type['idType'] ?>" <?= $type['idType'] == $projet['idType'] ? 'selected' : '' ?>>
                        <?= $type['libelle_type'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-warning btn-lg">Modifier Projet</button>
            <a href="index.php" class="btn btn-secondary btn-lg">Annuler</a>
        </div>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
