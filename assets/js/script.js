document.addEventListener("DOMContentLoaded", function () {

    document.getElementById("formEtudiant").addEventListener("submit", function (e) {

        let nom = document.getElementById("nom").value.trim();
        let prenom = document.getElementById("prenom").value.trim();

        if (nom === "" || prenom === "") {
            alert("Veuillez remplir tous les champs !");
            e.preventDefault();
        }

    });

});