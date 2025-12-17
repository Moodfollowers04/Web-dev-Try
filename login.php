<?php
// Démarrer une session pour stocker les informations de l'utilisateur
session_start();

// Identifiants statiques pour l'exemple (à remplacer par une base de données dans un vrai projet)
$valid_username = "20252146"; // Remplacez par votre identifiant
$valid_password = "Emm@nuel2010"; // Remplacez par votre mot de passe

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['name'] ?? '';
    $password = $_POST['password'] ?? '';

    // Vérification des identifiants
    if ($username === $valid_username && $password === $valid_password) {
        // Stocker les informations de l'utilisateur dans la session
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;

        // Rediriger vers la page bienvenu.html
        header('Location: bienvenu.html');
        exit;
    } else {
        // En cas d'échec, rediriger avec un message d'erreur
        $error_message = "Identifiant ou mot de passe incorrect.";
        header('Location: accueil.html?error=' . urlencode($error_message));
        exit;
    }
} else {
    // Si la page est accédée directement, rediriger vers le formulaire
    header('Location: accueil.html');
    exit;
}
?>