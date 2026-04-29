<?php
    session_start(); //inicia o reanuda la sesión del usuario en el servidor

    //requerimos los archivos necesarios para conectar y usar el modelo
    require_once '../config/Database.php';
    require_once '../models/User.php';

    /* EXPLIACIÓN DEL OPERADOR ??:
    
    Se llama "Null Coalesce"
    $_GET['action'] ?? '' significa:
        si existe 'action' no existe es null usa un texto vacio
        evita errores de Undefined index
    */

    $action = $_GET['action'] ?? '';

    //logica para cerrar sesión
    if($action === 'logout'){
        session_destroy(); //borra toda la información de la sesión en el servidor
        header("Location: ../login.php");//redirige físicamente al navegador login
        exit();
    }

    //vamos a indicar que toda la respuesta será un objeto JSON para JS
    header('Content-Type: application/json');

    try{
        $database = new Database(); //creamos la instancia de la base de datos
        $db = $database -> getConnection(); //obtenemos la conexión PDO
        $user = new User($db); //creamos el objeto usuario pasándole la conexión

        if($action === 'login'){
            //aplicamos  ?? también aquí para evitar errores 
            $u = $_POST['username'] ?? '';
            $p = $_POST['password'] ?? '';

            //llamamos a la función de login del modelo
            $userData = $user -> login($u, $p);

            if($userData){
                //si el login es correcto, guardamos datos en la sesión
                $_SESSION['user_id'] = $userData['idUser'];
                $_SESSION['user_name'] = $userData['username'];

                //enviamos éxito al sweealert del front
                echo json_encode(['status' => 'success']);
            } else {
                // Enviamos error si las credenciales no coinciden
                echo json_encode(['status' => 'error', 'message' => 'Usuario o clave incorrectos']);
            }
            exit();
        }
    }catch(Exception $e){
        //Si algo explota como el error 1054 lo capturmos aquí
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
?>