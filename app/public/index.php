
<?php
include "includes/header.php";
include("config.php");

// Récupération des stats
$agentsCount = $conn->query("SELECT COUNT(*) FROM agent")->fetch_row()[0];
$projetsCount = $conn->query("SELECT COUNT(*) FROM projet")->fetch_row()[0];
$typesCount = $conn->query("SELECT COUNT(*) FROM type_projet")->fetch_row()[0];
$affectationsCount = $conn->query("SELECT COUNT(*) FROM travailler")->fetch_row()[0];
?>
<style>
    .hero {
        background: linear-gradient(to right, #343a40, #495057);
        padding: 6rem 2rem;
        border-radius: 10px;
    }

    .hero h1 {
        font-size: 3rem;
        font-weight: 700;
    }

    .hero p {
        font-size: 1.5rem;
    }

    .card h3 {
        font-size: 2rem;
        font-weight: bold;
    }

    .card p {
        font-size: 1rem;
        margin-bottom: 0;
    }
</style>

<!-- Hero section -->
<div class="hero text-center text-light my-5 py-5">
    <h1 class="display-3 fw-bold">Bienvenue sur l'application de gestion</h1>
    <p class="lead">Gérez vos agents, projets, types et affectations facilement</p>
    <a href="agents/index.php" class="btn btn-primary btn-lg mx-2">Gérer Agents</a>
    <a href="projets/index.php" class="btn btn-success btn-lg mx-2">Gérer Projets</a>
    <a href="types/index.php" class="btn btn-info btn-lg mx-2">Gérer Types</a>
    <a href="affectations/index.php" class="btn btn-warning btn-lg mx-2">Gérer Affectations</a>
</div>

<!-- Dashboard stats -->
<div class="row text-center mb-5">
    <div class="col-md-3 mb-3">
        <div class="card border-dark shadow-sm">
            <div class="card-body">
                <h3><?= $agentsCount ?></h3>
                <p>Agents</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-dark shadow-sm">
            <div class="card-body">
                <h3><?= $projetsCount ?></h3>
                <p>Projets</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-dark shadow-sm">
            <div class="card-body">
                <h3><?= $typesCount ?></h3>
                <p>Types de Projet</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-dark shadow-sm">
            <div class="card-body">
                <h3><?= $affectationsCount ?></h3>
                <p>Affectations</p>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
