<?php include "configuration.php"; ?>

<h2>Ajouter un étudiant</h2>

<form action="traitement.php" method="POST">
    Nom: <input type="text" name="nom" required><br>
    Prénom: <input type="text" name="prenom" required><br>

    Filière:
    <select name="filiere_id">
        <?php
        $res = $conn->query("SELECT * FROM filieres");
        while ($row = $res->fetch_assoc()) {
            echo "<option value='" . $row['id'] . "'>" . $row['nom'] . "</option>";
        }
        ?>
    </select><br>

    <button type="submit">Ajouter</button>
</form>

<hr>

<h2>Liste des étudiants</h2>

<?php
$res = $conn->query("
SELECT etudiants.*, filieres.nom AS filiere 
FROM etudiants 
JOIN filieres ON etudiants.filiere_id = filieres.id
");

while ($row = $res->fetch_assoc()) {
    echo $row['nom'] . " " . $row['prenom'] . " (" . $row['filiere'] . ") ";

    echo "<a href='update.php?id=" . $row['id'] . "'>Modifier</a> ";
    echo "<a href='delete.php?id=" . $row['id'] . "'>Supprimer</a><br>";
}
?>