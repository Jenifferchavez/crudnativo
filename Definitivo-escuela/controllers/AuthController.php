<?php

session_start();

require_once '../config/Database.php';
require_once '../models/Usuario.php';

$action = $_GET['action'] ?? '';

if($action === 'logout') { 
    session_destroy();

    header("Location: ../login.php");
    exit();
}

header('Content-Type: application/json');

try {
    $database = new Database();
    $db = $database -> getConnection();
    $user = new Usuario($db);

    if($action === 'login') {
        $u = $_POST['username'] ?? '';
        $p = $_POST['password'] ?? '';

        $userData = $user -> login($u, $p);

        if($userData) { 
            $_SESSION['id_user'] = $userData['id_user'];
            $_SESSION['username'] = $userData['username'];
            $_SESSION['nombre'] = $userData['nombre'];

            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Credenciales incorrectas']);
        }
        exit();
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e -> getMessage()]);
}


?>