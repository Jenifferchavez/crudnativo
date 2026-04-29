<?php

  session_start();

  require_once '../config/Database.php';
  require_once '../models/User.php';

  $action = $_GET['action'] ?? '';

  if($action === 'logout'){
    session_destroy();

    header("Location: ../login.php");
    exit();
  }

  header('Content-Type: application/json');

  try {
    $database = new Database();
    $db = $database -> getConnection();
    $user = new User($db);

    if($action === 'login'){
      $u = $_POST['username'] ?? '';
      $p = $_POST['password'] ?? '';

      $userData = $user -> login($u, $p);

      if ($userData){
        $_SESSION['user_id'] = $userData['idUser'];
        $_SESSION['user_name'] = $userData['username'];

        echo json_encode(['status' => 'success']);
      }else{
          echo json_encode(['status' => 'error','message' => 'Usuario o clave incorrectos']);
      }
      exit();
    }
  } catch(Exception $e){
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);

  }






?>