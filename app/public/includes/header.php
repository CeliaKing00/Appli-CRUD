
<!DOCTYPE html>
<html>
<head>
    <title>Application Gestion de Projet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Style normal pour les autres pages */
        .navbar {
            padding: 0.5rem 1rem;
        }

        /* Style pour le header "hero" de l'accueil */
        .navbar-hero {
            padding: 4rem 2rem;           /* beaucoup plus grand verticalement */
            text-align: center;
            background: linear-gradient(to right, #343a40, #495057);
        }

        .navbar-hero .navbar-brand {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .navbar-hero .btn {
            font-size: 1.2rem;
            padding: 0.6rem 1.2rem;
        }

    </style>

</head>
<body>

<?php
// Détecter la page actuelle
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark <?= ($currentPage == 'index.php') ? 'navbar-hero' : '' ?>">
  <div class="container">
    <a class="navbar-brand" href="index.php"><center>Application Gestion de projet</center></a>
    <div>
        <a class="btn btn-outline-light me-2" href="../agents/index.php">Agents</a>
        <a class="btn btn-outline-light me-2" href="../types/index.php">Types</a>
        <a class="btn btn-outline-light me-2" href="../projets/index.php">Projets</a>
        <a class="btn btn-outline-light" href="../affectations/index.php">Affectations</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
