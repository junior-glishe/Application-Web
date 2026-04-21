<?php
include "configuration.php";

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM etudiants WHERE id=$id");
$data = $res->fetch_assoc();
?>

<form method="POST">
    Nom: <input type="text" name="nom" value="<?= $data['nom'] ?>"><br>
    Prénom: <input type="text" name="prenom" value="<?= $data['prenom'] ?>"><br>

    <button name="update">Modifier</button>
</form>

<?php
if (isset($_POST['update'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];

    $conn->query("UPDATE etudiants 
    SET nom='$nom', prenom='$prenom' 
    WHERE id=$id");

    header("Location: index.php");
}
?>