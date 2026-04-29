<?php

session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['id_user'])){
    echo json_encode(['status' => 'error', 'message' => 'Acceso Denegado']);
    exit();
}

require_once '../config/Database.php';
require_once '../models/Usuario.php';


$action = $_GET['action'] ?? '';

try{
    $database = new Database();
    $db = $database -> getConnection();


    if($action === 'save'){

      $idUser = $_POST['id_user'] ?? '';
      $nombre = $_POST['nombre'] ?? '';
      $apellido = $_POST['apellido'] ?? '';
      $em = $_POST['email'] ?? '';
      $rol = $_POST['rol'] ?? '';
      $creado = $_POST['creado_en'] ?? date('Y-m-d');
      $status = $_POST['STATUS'] ?? 0;

      if(empty($idUser)){
        $query = "INSERT INTO usuarios (nombre, apellido, rol, email, creado_en, STATUS) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $db -> prepare($query);
        $success = $stmt -> execute([$nombre, $apellido, $rol, $em, $creado, $status]);

      } else {
        $query = "UPDATE usuarios SET nombre = ?, apellido = ?, rol = ?, email = ?, creado_en = ?, STATUS = ? WHERE id_user = ?";

        $stmt = $db -> prepare($query);
        $success = $stmt -> execute([$nombre, $apellido, $rol, $em, $creado, $status, $idUser]);
      }

      echo json_encode(['status' => $success ? 'success' : 'error']);

    }

    if($action === 'delete'){
      $id = $_GET['id_user'] ?? '';
      if(!empty($id)){
        $query = "DELETE FROM usuarios WHERE id_user = ?";
        $stmt = $db -> prepare($query);
        $success = $stmt -> execute([$id]);
        echo json_encode(['status' => $success ? 'success' : 'error']);
      }
    }

} catch (Exception $e) {
  echo json_encode(['status' => 'error', 'message' => $e -> getMessage()]);
}


?>