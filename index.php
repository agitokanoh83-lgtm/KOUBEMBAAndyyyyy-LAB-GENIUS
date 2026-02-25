<?php
session_start();

// Simulation d'une base de données utilisateurs (Format JSON)
$users_db = [
    [
        'id' => 1,
        'username' => 'admin@labgenius.com',
        'password' => '$2y$10$7R.4bWjH6mGzX9vL5U.YeO8p1V8z6v8z6v8z6v8z6v8z6v8z6v8z6', // mdp: 'genius2024'
        'name' => 'Dr. Webster'
    ]
];

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // Validation simple
    if (empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs de sécurité.";
    } else {
        // Recherche de l'utilisateur (Simulation de requête SQL)
        $found_user = null;
        foreach ($users_db as $user) {
            if ($user['username'] === $email) {
                $found_user = $user;
                break;
            }
        }

        if ($found_user && password_verify($password, $user['password'])) {
            // Authentification réussie
            $_SESSION['user_id'] = $found_user['id'];
            $_SESSION['user_name'] = $found_user['name'];
            header("Location: dashboard.php"); // Redirection vers le labo
            exit();
        } else {
            $error = "Identifiants de séquençage incorrects.";
        }
    }
}
?>