
<?php
include "../includes/header.php";
include("../config.php");

if ($_POST) {
    $conn->query("INSERT INTO agent 
    (nom, prenom, fonction, email, telephone, date_embauche)
    VALUES (
    '{$_POST['nom']}',
    '{$_POST['prenom']}',
    '{$_POST['fonction']}',
    '{$_POST['email']}',
    '{$_POST['telephone']}',
    '{$_POST['date_embauche']}'
    )");

    header("Location: index.php");
}
?>

<div class="container my-5">
    <h2 class="mb-4 text-center">Ajouter un Agent</h2>

    <form action="store.php" method="POST" class="needs-validation" novalidate>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
                <div class="invalid-feedback">Veuillez entrer le nom.</div>
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" required>
                <div class="invalid-feedback">Veuillez entrer le prénom.</div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="fonction" class="form-label">Fonction</label>
                <input type="text" class="form-control" id="fonction" name="fonction">
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="text" class="form-control" id="telephone" name="telephone">
            </div>
            <div class="col-md-6">
                <label for="date_embauche" class="form-label">Date d'embauche</label>
                <input type="date" class="form-control" id="date_embauche" name="date_embauche">
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary btn-lg">Ajouter Agent</button>
        </div>
    </form>
</div>

<script>
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>

<?php include "../includes/footer.php"; ?>
