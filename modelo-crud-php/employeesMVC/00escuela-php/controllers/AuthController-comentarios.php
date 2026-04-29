<?php
session_start(); //sirve para: 1. iniciar sesión en PHP. 2. usar $_SESSION. 3.mantener datos del usuario

require_once '../config/Database.php';
require_once '../models/usuario.php';
//Incluye (carga) archivos de PHP en el archivo actual.

/*
PARTE 3 OPERADOR ??:
Operador de fusión nula (null coalescing operator)
Devuelve el primer valor que sí existe y no es null.

Ejemplo:
$nombre = $_GET['nombre'] ?? 'Invitado';
Esto quiere decir, si $_GET['nombre'] existe → úsalo
si NO → usa 'Invitado'. 

es como decir:
if (isset($_GET['nombre'])) {
    $nombre = $_GET['nombre'];
} else {
    $nombre = 'Invitado';
}
pero especificamente para verificar que exista un valor como tal.
*/ 
$action = $_GET['action'] ?? '';


//LÓGICA PARA CERRAR SESIÓN 
if($action === 'logout'){
    session_destroy(); 
    header("Location: ../login.php");
    exit();

    /*Se crea un if para entrar a evaluar algo, entonces, si la acción fue identifica a 'logout', entonces se empieza a ejecutar el siguiente código:

    'session_destroy();'  elimina todos los datos de sesión del servidor (el usuario deja de estar identificado).

    'header("Location: ../login.php");' envía una cabecera HTTP que le indica al navegador que debe FÍSICAMENTE redirigirse a otra URL, en este caso, el navegador de login.

    'exit();'  detiene inmediatamente la ejecución del resto del script.
    
    */
}

/*Esta cabecera le dice al navegador (y a JavaScript en el frontend) que la respuesta que va a recibir es un objeto JSON, no HTML. Esto es importante porque el frontend usa fetch() o XMLHttpRequest y espera poder parsear la respuesta como JSON.
Sin esta cabecera, el navegador podría interpretar la respuesta como texto plano o HTML, y el JSON.parse() en JavaScript podría fallar o comportarse de forma inconsistente según el navegador.

¿QUÉ ES UN OBJETO JSON?
Un objeto JSON es una forma de representar datos estructurados como texto, de manera que tanto los humanos como las máquinas puedan leerlo fácilmente.
JSON significa JavaScript Object Notation. Aunque nació en JavaScript, hoy lo usan prácticamente todos los lenguajes: PHP, Python, Java, etc.
*/

header('Content-Type: application/json');

try{ //se le dice al código que intente realizar las acciones dentro de este try.

/*
¿QUÉ ES UNA INYECCIÓN DE DEPENDENCIAS?
es una forma de diseñar tu código para que una clase no cree por sí misma los objetos que necesita, sino que se los “inyecten” desde afuera. 

Acá se aplica el patrón de inyección de dependencias: primero se crea la conexión a la base de datos, y luego esa conexión se le "inyecta" al modelo User en lugar de que el modelo la cree por su cuenta. Esto hace el código más modular y fácil de mantener, porque si cambias la base de datos, solo tocas Database.php.
Si se intentara crear new User() sin pasarle $db, el modelo no tendría cómo ejecutar consultas SQL.
*/
    $database = new Database(); //Primero se crea un objeto de la clase 'Database' que fue la que se creo en el primer archivo que lleva el mismo nombre y que está guardando las credenciales de conexión con la BD.

    $db = $database -> getConnection(); //getConnection() normalmente devuelve un objeto de tipo PDO (la conexión real a la base de datos). Entonces: $database → la máquina. $db → el cable conectado listo para usar

    $user = new User($db); //Aquí entra la inyección de dependencias. Le estás pasando la conexión ($db) al modelo User. Eso significa: User no crea la conexión --> User recibe la conexión ya lista. Es como decir “Oye User, aquí tienes la base de datos, úsala.”

    if($action === 'login'){ //si la action es de login, entonces... 

        $u = $_POST['username'] ?? '';
        $p = $_POST['password'] ?? '';
        /* Se usa el mismo operador ?? para leer los datos enviados por el formulario vía POST. Si el formulario se envió correctamente, $_POST['username'] tendrá el valor escrito; si por alguna razón no viene, se usa una cadena vacía en lugar de generar un error. 
        
        Sin esto, una petición malformada (sin los campos username o password) detendría el script con un error en lugar de manejarse con gracia. */

        //SE LLAMA A LA FUNCIÓN DE LOGIN DEL MODELO
        $userData = $user -> login($u, $p);   
        //Se delega la lógica de verificación al modelo User. Si retorna datos del usuario, significa que las credenciales son correctas 

        //Si las credenciales de login son correctas, se guardan en '$_SESSION' para que las páginas siguientes sepan quién está logueado, y se responde con JSON de éxito
        if($userData){
            $_SESSION['user_id'] = $userData['idUser'];
            $_SESSION['user_name'] = $userData['username'];

            //'json_encode()' convierte el arreglo PHP a texto JSON válido que JavaScript puede leer. Sin él, el frontend recibiría texto PHP que no sabe cómo procesar.

            echo json_encode(['status' => 'success']);

        }else{
            echo json_encode(['status' => 'error', 'message' => 'Usuario o clave incorrectos']);
        }
        exit(); //El exit() al final evita que el intérprete siga ejecutando código innecesario después de haber respondido.
    }

}catch(PDOException $e){
    //Si explota algún error, lo capturamos aquí. 
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}





?>