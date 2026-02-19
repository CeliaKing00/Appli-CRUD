
<?php
include "../includes/header.php";
include("../config.php");

$types = $conn->query("SELECT * FROM type_projet");

if ($_POST) {
    $conn->query("INSERT INTO projet
    (nomProjet, description, date_debut, date_fin, budget, statut, idType)
    VALUES (
    '{$_POST['nomProjet']}',
    '{$_POST['description']}',
    '{$_POST['date_debut']}',
    '{$_POST['date_fin']}',
    '{$_POST['budget']}',
    '{$_POST['statut']}',
    {$_POST['idType']}
    )");

    header("Location: index.php");
}
?>

<form action="store.php" method="POST" class="needs-validation" novalidate>
    <div class="mb-3">
        <label class="form-label">Nom Projet</label>
        <input type="text" name="nomProjet" class="form-control" required>
        <div class="invalid-feedback">Veuillez entrer le nom du projet.</div>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <label>Date Début</label>
            <input type="date" name="date_debut" class="form-control">
        </div>
        <div class="col-md-4">
            <label>Date Fin</label>
            <input type="date" name="date_fin" class="form-control">
        </div>
        <div class="col-md-4">
            <label>Budget</label>
            <input type="number" name="budget" class="form-control">
        </div>
    </div>

    <div class="mb-3">
        <label>Statut</label>
        <input type="text" name="statut" class="form-control">
    </div>

    <div class="mb-3">
        <label>Type de Projet</label>
        <select name="idType" class="form-select" required>
            <?php while($t = $types->fetch_assoc()): ?>
                <option value="<?= $t['idType'] ?>"><?= $t['libelle_type'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="text-center">
        <button type="submit" class="btn btn-success btn-lg">Ajouter Projet</button>
    </div>
<?php include "../includes/footer.php"; ?>
