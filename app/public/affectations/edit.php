<?php
include "../includes/header.php";
include("../config.php");

$idAgent = $_GET['idAgent'] ?? null;
$idProjet = $_GET['idProjet'] ?? null;
if (!$idAgent || !$idProjet) { echo "<p class='text-danger'>Affectation introuvable.</p>"; include(__DIR__ . "/../includes/footer.php"); exit; }

$stmt = $conn->prepare("SELECT * FROM travailler WHERE idAgent = ? AND idProjet = ?");
$stmt->bind_param("ii", $idAgent, $idProjet);
$stmt->execute();
$result = $stmt->get_result();
$aff = $result->fetch_assoc();

// Pour les select agents/projets
$agents = $conn->query("SELECT idAgent, nom, prenom FROM agent");
$projets = $conn->query("SELECT idProjet, nomProjet FROM projet");
?>

<div class="container my-5">
    <h2 class="mb-4 text-center">Modifier Affectation</h2>
    <form action="update.php" method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="idAgentOld" value="<?= $idAgent ?>">
        <input type="hidden" name="idProjetOld" value="<?= $idProjet ?>">

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Agent</label>
                <select class="form-select" name="idAgent" required>
                    <?php while($a = $agents->fetch_assoc()): ?>
                        <option value="<?= $a['idAgent'] ?>" <?= $a['idAgent'] == $aff['idAgent'] ? 'selected' : '' ?>>
                            <?= $a['nom'] . " " . $a['prenom'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Projet</label>
                <select class="form-select" name="idProjet" required>
                    <?php while($p = $projets->fetch_assoc()): ?>
                        <option value="<?= $p['idProjet'] ?>" <?= $p['idProjet'] == $aff['idProjet'] ? 'selected' : '' ?>>
                            <?= $p['nomProjet'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Rôle</label>
            <input type="text" class="form-control" name="role" value="<?= $aff['role'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Date Affectation</label>
            <input type="date" class="form-control" name="date_affectation" value="<?= $aff['date_affectation'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">NumT</label>
            <input type="number" class="form-control" name="numT" value="<?= $aff['numT'] ?>">
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-warning btn-lg">Modifier Affectation</button>
            <a href="index.php" class="btn btn-secondary btn-lg">Annuler</a>
        </div>
    </form>
</div>

<?php include(__DIR__ . "/../includes/footer.php"); ?>
