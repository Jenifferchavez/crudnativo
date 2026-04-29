<?php
    session_start(); //Inicia o reanuda la sesión del usuario en el servidor

    //Requerimos los archivos necesarios para conectra y usar el modelo
    require_once '../config/Database.php';
    require_once '../models/User.php';

    /*Explicacipon del operador ??

    Se llama "Null Coalesce"
    $_GET['action'] ?? '' significa: 
        si existe 'action' no existe es null usa un texto vacío 
        evita errores de Undefined index
    */

    $action = $_GET['action'] ?? '';

    //Lógica para cerrar sesión
    if($action === 'logout'){
        session_destroy(); //Borra toda la informacipon de la sesión en el servidor
        header("Location: ../login.php"); //Redirige físicamente al navegador login
        exit();
    }

    //Vamos a indicar que toda la respuesta será un objeto JSON para JS
    header('Content-Type: application/json');

    try{
        $database = new Database();
        $db = $database -> getConnection();
        $user = new User($db);

        if($action === 'login'){
            //Aplicamos ?? también aquí para evitar errores
            $u = $_POST['username'] ?? '';
            $p = $_POST['password'] ?? '';

            //Llamamos a la función de login del modelo
            $userData = $user -> login($u, $p);

            if($userData){
                //Si el login es correcto, guardamos datos en la sesión
                $_SESSION['user_id'] = $userData['idUser'];
                $_SESSION['user_name'] = $userData['username'];

                //Enviamos éxito al sweetalert del front
                echo json_encode(['status' => 'success']);
            }else{
                echo json_encode(['status' => 'error', 'message' => 'Usuario o clave incorrectos']);
            }
            exit();
        }
    }catch(PDOException $e){
        //Si algo explota cómo el error 1054 lo capturamos aquí
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
?>