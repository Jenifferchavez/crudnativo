<?php
/**
 * EmployeeController.php: Gestiona CRUD completo (Crear, Leer, Actualizar, Borrar).
 */

  session_start(); //Iniciamos sesión para validar que el usuario no sea un intruso
  header('Content-Type: application/json');


  //parche de seguridad: si no hay sesión, bloqueamos cualquier intento de modificación
  if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once '../config/Database.php';
require_once '../models/Employee.php';

$action = $_GET['action'] ?? '';

try{
  $database = new Database();
  $db = $database -> getConnection();

  //ACCIÓN PARA GUARDAR O EDITAR
  if ($action === 'save') {
    $idE = $_POST['idEmployee'] ?? '';
    $fullname = $_POST['full_name'] ?? '';
    $pos = $_POST['position'] ?? '';
    $em = $_POST['email'] ?? '';
    $hiring_date = $_POST['hiring_date'] ?? date('Y-m-d');
    $status = $_POST['status'] ?? 0;

    if(empty($idE)){ 
      //INSERTAR NUEVO USUARIO
      $query = "INSERT INTO employees (full_name, position, email, hiring_date, status) VALUES (?, ?, ?, ?, ?)";
      $stmt = $db -> prepare($query);
      $success = $stmt->execute([$fullname, $pos, $em, $hiring_date, $status]);

    } else {
      //ACTUALIZAR EXISTENTE
      $query = "UPDATE employees SET full_name = ?, position = ?, email = ?, hiring_date = ?, status = ? WHERE idEmployee = ?";
      $stmt = $db -> prepare($query);
      $success = $stmt -> execute([$fullname, $pos, $em, $hiring_date, $status, $idE]);
    }

    echo json_encode(['status' => $success ? 'success' : 'error']);
  }

//ACCIÓN DE ELIMINAR
  if($action === 'delete'){
      $id = $_GET['idEmployee'] ?? '';
      if(!empty($id)){
          $query = "DELETE FROM employees WHERE idEmployee = ?";
          $stmt = $db -> prepare($query);
          $success = $stmt -> execute([$id]);
          echo json_encode(['status' => $success ? 'success' : 'error']);
      }
  }

} catch (Exception $e) {
  //si algo falla (error de sql, etc) lo enviamos como mensaje de error
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}


?>