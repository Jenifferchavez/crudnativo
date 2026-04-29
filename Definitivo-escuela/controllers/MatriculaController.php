<?php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once '../config/Database.php';
require_once '../models/Matricula.php';


$action = $_GET['action'] ?? '';

try {
    $database = new Database();
    $db = $database->getConnection();


    if ($action === 'save') {
        
        $idMatricula  = $_POST['id_matricula'] ?? '';
        $idEstudiante = $_POST['estudiante_id'] ?? '';
        $idCurso = $_POST['curso_id'] ?? '';
        $fecha = $_POST['fecha'] ?? date('Y-m-d');
        $status = $_POST['STATUS'] ?? 0;

        if (empty($idMatricula)) {
            $query = "INSERT INTO matriculas (estudiante_id, curso_id, fecha, STATUS) VALUES (?, ?, ?, ?)";
            $stmt = $db -> prepare($query);
            $success = $stmt -> execute([$idEstudiante, $idCurso, $fecha, $status]);

        } else {
            $query = "UPDATE matriculas SET estudiante_id = ?, curso_id = ?, fecha = ?, STATUS = ? WHERE id_matricula = ?";
            $stmt = $db -> prepare($query);
            $success = $stmt -> execute([$idEstudiante, $idCurso, $fecha, $status, $idMatricula]);
        }

        echo json_encode(['status' => $success ? 'success' : 'error']);
    }

    if ($action === 'delete') {
        $id = $_GET['id_matricula'] ?? '';
        if (!empty($id)) {
            $query = "DELETE FROM matriculas WHERE id_matricula = ?";
            $stmt = $db -> prepare($query);
            $success = $stmt -> execute([$id]);
            echo json_encode(['status' => $success ? 'success' : 'error']);
        }
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e -> getMessage()]);
}