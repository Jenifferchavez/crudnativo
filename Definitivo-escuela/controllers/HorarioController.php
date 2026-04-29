<?php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once '../config/Database.php';
require_once '../models/Horario.php';

$action = $_GET['action'] ?? '';

try {
    $database = new Database();
    $db = $database->getConnection();

    if ($action === 'save') {
        
        $idHorario  = $_POST['id_horario'] ?? '';
        $idCurso    = $_POST['curso_id'] ?? '';
        $diaSemana  = $_POST['dia_semana'] ?? '';
        $horaInicio = $_POST['hora_inicio'] ?? '';
        $horaFin    = $_POST['hora_fin'] ?? '';
        $salon       = $_POST['salon'] ?? '';

        if (empty($idHorario)) {
            $query = "INSERT INTO horarios (curso_id, dia_semana, hora_inicio, hora_fin, salon) VALUES (?, ?, ?, ?, ?)";
            $stmt = $db -> prepare($query);
            $success = $stmt -> execute([$idCurso, $diaSemana, $horaInicio, $horaFin, $salon]);

        } else {
            $query = "UPDATE horarios SET curso_id = ?, dia_semana = ?, hora_inicio = ?, hora_fin = ?, salon = ? WHERE id_horario = ?";
            $stmt = $db -> prepare($query);
            $success = $stmt -> execute([$idCurso, $diaSemana, $horaInicio, $horaFin, $salon, $idHorario]);
        }

        echo json_encode(['status' => $success ? 'success' : 'error']);
    }

    if ($action === 'delete') {
        $id = $_GET['id_horario'] ?? '';
        if (!empty($id)) {
            $query = "DELETE FROM horarios WHERE id_horario = ?";
            $stmt = $db -> prepare($query);
            $success = $stmt -> execute([$id]);
            echo json_encode(['status' => $success ? 'success' : 'error']);
        }
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e -> getMessage()]);
}
?>