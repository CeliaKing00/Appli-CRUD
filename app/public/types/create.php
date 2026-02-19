
<?php
include "../includes/header.php";
include("../config.php");

if ($_POST) {
    $conn->query("INSERT INTO type_projet 
    (libelle_type, description_type)
    VALUES (
    '{$_POST['libelle_type']}',
    '{$_POST['description_type']}'
    )");

    header("Location: index.php");
}
?>

<form action="store.php" method="POST" class="needs-validation" novalidate>
    <div class="mb-3">
        <label>Libellé</label>
        <input type="text" name="libelle_type" class="form-control" required>
        <div class="invalid-feedback">Veuillez entrer le libellé.</div>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description_type" class="form-control" rows="3"></textarea>
    </div>
    <div class="text-center">
        <button type="submit" class="btn btn-info btn-lg">Ajouter Type</button>
    </div>
</form>

<?php include "../includes/footer.php"; ?>
