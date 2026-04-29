<?php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once '../config/Database.php';
require_once '../models/Estudiante.php';


$action = $_GET['action'] ?? '';

try{
    $database = new Database();
    $db = $database -> getConnection();

    if($action === 'save'){

      //TABLA ESTUDIANTES 
      $idEstudiante = $_POST['id_estudiante'] ?? '';
      $fechaNac = $_POST['fecha_nacimiento'] ?? date('Y-m-d');
      $telefono = trim($_POST['telefono'] ?? '');
      $direccion = trim($_POST['direccion'] ?? '');
      $fechaIngreso = $_POST['fecha_ingreso'] ?? date('Y-m-d');
      $status = $_POST['STATUS'] ?? 0;

      //TABLA USUARIOS
      $nombre = trim($_POST['nombre'] ?? '');
      $apellido = trim($_POST['apellido'] ?? '');
      $em = trim($_POST['email'] ?? '');
      $password = $_POST['password'] ?? '';
      $rol = trim($_POST['rol'] ?? '');
      $username = trim($_POST['username'] ?? '');
      

      if(empty($idEstudiante)){

        $db -> beginTransaction(); 

        $queryUsuario = "INSERT INTO usuarios (nombre, apellido, email, PASSWORD, rol, STATUS, username) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmtUser = $db -> prepare($queryUsuario);
        $success = $stmtUser -> execute([$nombre, $apellido, $em, $password, 'estudiante', $status, $username]);
        $newUserId = $db->lastInsertId();


        $queryEstudiante = "INSERT INTO estudiantes (usuario_id, fecha_nacimiento, telefono, direccion, fecha_ingreso, STATUS) VALUES (?, ?, ?, ?, ?, ?)";
        $stmtEstudiante = $db -> prepare($queryEstudiante);
        $success = $stmtEstudiante -> execute([$newUserId, $fechaNac, $telefono, $direccion, $fechaIngreso, $status]);

        $db -> commit();

      } else {
        $query = "UPDATE estudiantes SET fecha_nacimiento = ?, telefono = ?, direccion = ?, fecha_ingreso = ?, STATUS = ? WHERE id_estudiante = ?";
        $stmt = $db -> prepare($query);
        $success = $stmt-> execute([$fechaNac, $telefono, $direccion, $fechaIngreso, $status, $idEstudiante]);
      }

      echo json_encode(['status' => $success ? 'success' : 'error']);

    }

    if($action === 'delete'){
      $id = $_GET['id_estudiante'] ?? '';
      if(!empty($id)){
        $query = "DELETE FROM estudiantes WHERE id_estudiante = ?";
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


?>




