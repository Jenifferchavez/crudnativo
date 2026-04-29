<?php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once '../config/Database.php';
require_once '../models/Profesor.php';


$action = $_GET['action'] ?? '';

try{
    $database = new Database();
    $db = $database -> getConnection();

    if($action === 'save'){

    //TABLA PROFESORES 
      $idProfesor = $_POST['id_profesor'] ?? '';
      $asignatura = trim($_POST['asignatura'] ?? '');
      $telefono = trim($_POST['telefono'] ?? '');
      $status = $_POST['STATUS'] ?? 0;

    //TABLA USUARIOS
      $nombre = trim($_POST['nombre'] ?? '');
      $apellido = trim($_POST['apellido'] ?? '');
      $em = trim($_POST['email'] ?? '');
      $password = $_POST['password'] ?? '';
      $rol = trim($_POST['rol'] ?? '');
      $username = trim($_POST['username'] ?? '');


      if(empty($idProfesor)){

        $db -> beginTransaction();

        $queryUsuario = "INSERT INTO usuarios (nombre, apellido, email, PASSWORD, rol, STATUS, username) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmtUser = $db -> prepare($queryUsuario);
        $success = $stmtUser -> execute([$nombre, $apellido, $em, $password, 'profesor', $status, $username]);
        $newUserId = $db->lastInsertId();

        $queryProfesor = "INSERT INTO profesores (usuario_id, asignatura, telefono, STATUS) VALUES (?, ?, ?, ?)";
        $stmtProfesor = $db -> prepare($queryProfesor);
        $success = $stmtProfesor -> execute([$newUserId, $asignatura, $telefono, $status]);

        $db->commit();

      } else {
        $query = "UPDATE profesores SET asignatura = ?, telefono = ?, STATUS = ? WHERE id_profesor = ?";
        $stmt = $db -> prepare($query);
        $success = $stmt -> execute([$asignatura, $telefono, $status, $idProfesor]);
      }

      echo json_encode(['status' => $success ? 'success' : 'error']);

    }

    if ($action === 'delete') {
        $id = $_GET['id_profesor'] ?? '';
        if(!empty($id)) {
          $query = "DELETE FROM profesores WHERE id_profesor = ?";
          $stmt = $db -> prepare($query);
          $success = $stmt -> execute([$id]);
            echo json_encode(['status' => $success ? 'success' : 'error']);
        }
    }
} catch (Exception $e) {
  if ($db->inTransaction()) {
        $db->rollBack();
  }
  echo json_encode(['status' => 'error', 'message' => $e -> getMessage()]);
}

