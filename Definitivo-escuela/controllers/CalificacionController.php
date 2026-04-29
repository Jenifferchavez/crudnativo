<?php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once '../config/Database.php';


$action = $_GET['action'] ?? '';

try {
    $database = new Database();
    $db = $database->getConnection();

    if ($action === 'save') {
        $idCalificacion = $_POST['id_calificacion'] ?? '';
        $idMatricula = $_POST['matricula_id'] ?? '';
        $nota1 = $_POST['nota_1'] ?? 0;
        $nota2 = $_POST['nota_2'] ?? 0;
        $nota3 = $_POST['nota_3'] ?? 0;
        $notaFinal = $_POST['nota_final'] ?? 0;
        $observaciones = trim($_POST['observaciones'] ?? '');

        if (empty($idCalificacion)) {
          $query = "INSERT INTO calificaciones (matricula_id, nota_1, nota_2, nota_3, nota_final, observaciones) VALUES (?, ?, ?, ?, ?, ?)";
          $stmt = $db -> prepare($query);
          $success = $stmt -> execute([$idMatricula, $nota1, $nota2, $nota3, $notaFinal, $observaciones]);

        } else {
          $query = "UPDATE calificaciones SET nota_1 = ?, nota_2 = ?, nota_3 = ?, nota_final = ?, observaciones = ? WHERE id_calificacion = ?";
          $stmt = $db->prepare($query);
          $success = $stmt->execute([$nota1, $nota2, $nota3, $notaFinal, $observaciones, $idCalificacion]);
        }

        echo json_encode(['status' => $success ? 'success' : 'error']);
    }

    if ($action === 'delete') {
        $id = $_GET['id_calificacion'] ?? '';
        if (!empty($id)) {
            $query = "DELETE FROM calificaciones WHERE id_calificacion = ?";
            $stmt = $db->prepare($query);
            $success = $stmt->execute([$id]);
            echo json_encode(['status' => $success ? 'success' : 'error']);
        }
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}