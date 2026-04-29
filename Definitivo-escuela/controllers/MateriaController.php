<?php

session_start();
header('Content-Type: application/json');


if (!isset($_SESSION['id_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once '../config/Database.php';
require_once '../models/Materia.php';

$action = $_GET['action'] ?? '';

try {
    $database = new Database();
    $db = $database -> getConnection();

    
    if ($action === 'save') {
        
        $idMateria = $_POST['id_materia'] ?? ''; 
        $nombreMateria = $_POST['nombre'] ?? '';
        $descripcion = trim($_POST['descripcion'] ?? '');
        $creditos = $_POST['creditos'] ?? 0;
        $status = $_POST['STATUS'] ?? 0;

        if (empty($idMateria)) {
            $query = "INSERT INTO materias (nombre, descripcion, creditos, STATUS) VALUES (?, ?, ?, ?)";
            $stmt = $db -> prepare($query);
            $success = $stmt -> execute([$nombreMateria, $descripcion, $creditos, $status]);

        } else {
            $query = "UPDATE materias SET nombre = ?, descripcion = ?, creditos = ?, STATUS = ? WHERE id_materia = ?";
            $stmt = $db -> prepare($query);
            $success = $stmt -> execute([$nombreMateria, $descripcion, $creditos, $status, $idMateria]);
        }

        echo json_encode(['status' => $success ? 'success' : 'error']);
    }

    if ($action === 'delete') {
        $id = $_GET['id_materia'] ?? '';
        if (!empty($id)) {
            $query = "DELETE FROM materias WHERE id_materia = ?";
            $stmt = $db -> prepare($query);
            $success = $stmt -> execute([$id]);
            echo json_encode(['status' => $success ? 'success' : 'error']);
        }
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e -> getMessage()]);
}

?>