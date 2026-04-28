<?php include "configuration.php"; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/styles.css">
</head>

<body>

    <h1>Gestion des étudiants</h1>

    <!-- FORMULAIRE -->
    <form id="formEtudiant" action="traitement.php" method="POST">
        <label>Nom <span>*</span></label>
        <input type="text" name="nom" id="nom">

        <label>Prénom <span>*</span></label>
        <input type="text" name="prenom" id="prenom">

        <label>Filière <span>*</span></label>
        <select name="filiere_id">
            <?php
            $res = $conn->query("SELECT * FROM filieres");
            while ($row = $res->fetch_assoc()) {
                echo "<option value='" . $row['id'] . "'>" . $row['nom'] . "</option>";
            }
            ?>
        </select>

        <button type="submit">Ajouter</button>
    </form>

    <hr>

    <h2 style="display: flex; justify-content:center;">Liste des étudiants</h2>

    <table class="table-etudiants">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Filière</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("
        SELECT etudiants.*, filieres.nom AS filiere 
        FROM etudiants 
        JOIN filieres ON etudiants.filiere_id = filieres.id
        ");

            while ($row = $res->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['nom'] . "</td>";
                echo "<td>" . $row['prenom'] . "</td>";
                echo "<td>" . $row['filiere'] . "</td>";
                echo "<td>
                    <a class='btn-modifier' href='update.php?id=" . $row['id'] . "'>Modifier</a>
                    <a class='btn-supprimer' href='delete.php?id=" . $row['id'] . "' onclick='return confirmerSuppression()'>Supprimer</a>
                  </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <script src="assets/js/script.js"></script>

</body>

</html>