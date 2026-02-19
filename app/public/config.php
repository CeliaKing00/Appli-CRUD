

<?php
$host = "localhost";
$user = "root";
$pass = "root"; 
$db   = "local";
$port = "10024";

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}
if ($conn->connect_error) die("Erreur DB: " . $conn->connect_error);

?>