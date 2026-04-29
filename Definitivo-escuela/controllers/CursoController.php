<?php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once '../config/Database.php';
require_once '../models/Curso.php';


$action = $_GET['action'] ?? '';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if($action === 'save') {
      $idCurso= $_POST['id_curso'] ?? '';
      $idMateria = $_POST['materia_id'] ?? '';
      $idProfesor = $_POST['profesor_id'] ?? '';
      $periodo = $_POST['periodo'] ?? '';
      $anio = $_POST['anio'] ?? date('Y');
      $cupoMax = $_POST['cupo_max'] ?? 0;
      $status = $_POST['STATUS'] ?? 1;

      if(empty($idCurso)) {
        $query = "INSERT INTO cursos (materia_id, profesor_id, periodo, anio, cupo_max, STATUS)  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $db -> prepare($query);
        $success = $stmt -> execute([$idMateria, $idProfesor, $periodo, $anio, $cupoMax, $status]);

      } else {
        $query = "UPDATE cursos SET materia_id = ?, profesor_id = ?, periodo = ?, anio = ?, cupo_max = ?, STATUS = ? WHERE id_curso = ?";
        $stmt = $db -> prepare($query);
        $success = $stmt -> execute([$idMateria, $idProfesor, $periodo, $anio, $cupoMax, $status, $idCurso]);
      }

      echo json_encode(['status' => $success ? 'success' : 'error']);
    }

    if ($action === 'delete') {
        $id = $_GET['id_curso'] ?? '';
        if (!empty($id)) {
            $query = "DELETE FROM cursos WHERE id_curso = ?";
            $stmt = $db -> prepare($query);
            $success = $stmt -> execute([$id]);
            echo json_encode(['status' => $success ? 'success' : 'error']);
        }
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e -> getMessage()]);
}
?>
