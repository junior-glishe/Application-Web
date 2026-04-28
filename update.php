<?php
include "configuration.php";

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM etudiants WHERE id=$id");
$data = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier étudiant</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="container">

        <h2 style="display:flex; justify-content:center;">Modifier un étudiant</h2>

        <form method="POST" class="form-update">

            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" value="<?= $data['nom'] ?>">
            </div>

            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" value="<?= $data['prenom'] ?>">
            </div>

            <!-- FILIERE -->
            <div class="form-group">
                <label>Filière</label>
                <select name="filiere_id">
                    <?php
                    $resF = $conn->query("SELECT * FROM filieres");
                    while ($row = $resF->fetch_assoc()) {
                        $selected = ($row['id'] == $data['filiere_id']) ? "selected" : "";
                        echo "<option value='{$row['id']}' $selected>{$row['nom']}</option>";
                    }
                    ?>
                </select>
            </div>

            <button name="update" class="btn-update">Modifier</button>


        </form>

    </div>

</body>

</html>

<?php
if (isset($_POST['update'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $filiere_id = $_POST['filiere_id'];

    $conn->query("UPDATE etudiants 
    SET nom='$nom', prenom='$prenom', filiere_id='$filiere_id' 
    WHERE id=$id");

    header("Location: index.php");
}
?>