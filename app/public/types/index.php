
<?php
include("../config.php");
include "../includes/header.php";
$result = $conn->query("SELECT * FROM type_projet");
?>

<h2>Liste des Types de Projet</h2>
<a href="create.php" class="btn btn-primary mb-3">+ Ajouter Type</a>

<table class="table table-custom table-hover">
  <thead>
    <tr>
      <th style="width:10%;">ID</th>
      <th style="width:30%;">Libellé</th>
      <th style="width:50%;">Description</th>
      <th style="width:10%;">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['idType'] ?></td>
      <td><?= $row['libelle_type'] ?></td>
      <td><?= $row['description_type'] ?></td>
      <td>
        <a href="edit.php?id=<?= $row['idType'] ?>" class="btn btn-warning btn-sm">Modifier</a>
        <a href="delete.php?id=<?= $row['idType'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php include "../includes/footer.php"; ?>
