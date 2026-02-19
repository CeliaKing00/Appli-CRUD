
<?php
include "../includes/header.php";
include("../config.php");

$result = $conn->query("
    SELECT projet.*, type_projet.libelle_type
    FROM projet
    JOIN type_projet ON projet.idType = type_projet.idType
");
?>

<h2>Liste des Projets</h2>
<a href="create.php" class="btn btn-primary mb-3">+ Ajouter Projet</a>

<table class="table table-bordered table-striped table-hover text-center align-middle">
  <thead class="table-dark border-dark">
    <tr>
      <th style="width:5%;">ID</th>
      <th style="width:20%;">Nom Projet</th>
      <th style="width:30%;">Description</th>
      <th style="width:10%;">Date Début</th>
      <th style="width:10%;">Date Fin</th>
      <th style="width:10%;">Budget</th>
      <th style="width:10%;">Statut</th>
      <th style="width:5%;">Type</th>
      <th style="width:10%;">Actions</th>
    </tr>
  </thead>

  <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['idProjet'] ?></td>
      <td><?= $row['nomProjet'] ?></td>
      <td><?= $row['description'] ?></td>
      <td><?= $row['date_debut'] ?></td>
      <td><?= $row['date_fin'] ?></td>
      <td><?= $row['budget'] ?></td>
      <td><?= $row['statut'] ?></td>
      <td><?= $row['libelle_type'] ?></td>
      <td>
        <a href="edit.php?id=<?= $row['idProjet'] ?>" class="btn btn-warning btn-sm">Modifier</a>
        <a href="delete.php?id=<?= $row['idProjet'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
      </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php include "../includes/footer.php"; ?>
