
<?php
include "../includes/header.php";
include("../config.php");

$result = $conn->query("
    SELECT travailler.*, agent.nom, agent.prenom, projet.nomProjet
    FROM travailler
    JOIN agent ON travailler.idAgent = agent.idAgent
    JOIN projet ON travailler.idProjet = projet.idProjet
");
?>

<h2>Liste des Affectations</h2>
<a href="create.php" class="btn btn-primary mb-3">+ Nouvelle Affectation</a>

<table class="table table-custom table-hover">
  <thead>
    <tr>
      <th style="width:10%;">Agent</th>
      <th style="width:10%;">Projet</th>
      <th style="width:20%;">Rôle</th>
      <th style="width:20%;">Date Affectation</th>
      <th style="width:10%;">NumT</th>
      <th style="width:30%;">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['idAgent'] ?></td>
      <td><?= $row['idProjet'] ?></td>
      <td><?= $row['role'] ?></td>
      <td><?= $row['date_affectation'] ?></td>
      <td><?= $row['numT'] ?></td>
      <td>
        <a href="edit.php?idAgent=<?= $row['idAgent'] ?>&idProjet=<?= $row['idProjet'] ?>" class="btn btn-warning btn-sm">Modifier</a>
        <a href="delete.php?idAgent=<?= $row['idAgent'] ?>&idProjet=<?= $row['idProjet'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php include "../includes/footer.php"; ?>
