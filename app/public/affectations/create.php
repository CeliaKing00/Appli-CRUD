
<?php
include "../includes/header.php";
include("../config.php");

$agents = $conn->query("SELECT * FROM agent");
$projets = $conn->query("SELECT * FROM projet");

if ($_POST) {
    $conn->query("INSERT INTO travailler
    (idAgent, idProjet, role, date_affectation)
    VALUES (
    {$_POST['idAgent']},
    {$_POST['idProjet']},
    '{$_POST['role']}',
    '{$_POST['date_affectation']}'
    )");

    header("Location: index.php");
}
?>
<form action="create_travailler.php" method="POST" class="needs-validation" novalidate>
    <div class="mb-3">
        <label>Agent</label>
        <select name="idAgent" class="form-select" required>
            <?php
            $agents = $conn->query("SELECT idAgent, nom, prenom FROM agent");
            while ($agent = $agents->fetch_assoc()):
            ?>
            <option value="<?= $agent['idAgent'] ?>"><?= $agent['nom'].' '.$agent['prenom'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Projet</label>
        <select name="idProjet" class="form-select" required>
            <?php
            $projets = $conn->query("SELECT idProjet, nomProjet FROM projet");
            while ($projet = $projets->fetch_assoc()):
            ?>
            <option value="<?= $projet['idProjet'] ?>"><?= $projet['nomProjet'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Role</label>
        <input type="text" class="form-control" name="role" required>
    </div>

    <div class="mb-3">
        <label>Date d'affectation</label>
        <input type="date" class="form-control" name="date_affectation" required>
    </div>

    <div class="mb-3">
        <label>NumT</label>
        <input type="number" class="form-control" name="numT" required>
    </div>

    <div class="text-center">
        <button type="submit" class="btn btn-primary btn-lg">Ajouter Affectation</button>
    </div>
</form>

<?php include "../includes/footer.php"; ?>
