
<?php
include "../includes/header.php";
include("../config.php");

$id = $_GET['id'];
$conn->query("DELETE FROM agent WHERE idAgent=$id");
header("Location: index.php");
?>
<a href="delete.php?id=<?= $row['idAgent'] ?>" onclick="return confirm('Confirmer la suppression ?');" class="btn btn-danger btn-sm">Supprimer</a>

<?php include "../includes/footer.php"; ?>
