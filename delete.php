<?php
include "config.php";

$id = $_GET['id'];

$conn->query("DELETE FROM etudiants WHERE id=$id");

header("Location: index.php");
