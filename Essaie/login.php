<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    
    // Vérification des informations d'identification
    if ($username === "admin" && $password === "password") {
        // Authentification réussie
        echo "HI";
    } else {
        // Authentification échouée
        echo "Identifiants incorrects.";
    }
}
?>