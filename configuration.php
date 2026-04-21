<?php
$conn = new mysqli("localhost", "root", "", "gestion_etudiants");

if ($conn->connect_error) {
    die("Erreur connexion");
}
