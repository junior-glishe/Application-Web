<?php
include "configuration.php";

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$filiere_id = $_POST['filiere_id'];

$conn->query("INSERT INTO etudiants (nom, prenom, filiere_id)
VALUES ('$nom', '$prenom', '$filiere_id')");

header("Location: index.php");
