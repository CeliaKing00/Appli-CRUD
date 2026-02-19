
<?php
include "../includes/header.php";
include("../config.php");

$result = $conn->query("SELECT * FROM agent");
?>

<h2 class="mb-3">Liste des Agents</h2>

<a href="create.php" class="btn btn-primary mb-3">+ Ajouter Agent</a>

<table class="table table-bordered table-striped table-hover text-center align-middle">
  <thead class="table-dark border-dark">
    <tr>
      <th style="width:5%;">ID</th>
      <th style="width:15%;">Nom</th>
      <th style="width:15%;">Prénom</th>
      <th style="width:15%;">Fonction</th>
      <th style="width:20%;">Email</th>
      <th style="width:10%;">Téléphone</th>
      <th style="width:10%;">Date embauche</th>
      <th style="width:10%;">Actions</th>
    </tr>
  </thead>

<tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['idAgent'] ?></td>
<td><?= $row['nom'] ?></td>
<td><?= $row['prenom'] ?></td>
<td><?= $row['fonction'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['telephone'] ?></td>
<td><?= $row['date_embauche'] ?></td>
<td>
    <a href="edit.php?id=<?= $row['idAgent'] ?>" class="btn btn-warning btn-sm">Modifier</a>
    <a href="delete.php?id=<?= $row['idAgent'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php include "../includes/footer.php"; ?>
