<?php

/*
¿QUÉ ES UNA AUTHCONTROLLER?
1. El AuthController vs. Los Controllers de CRUD
El AuthController solo sirve para "abrir la puerta" (Login) o "dar la llave" (Registro). Una vez que el usuario está dentro, ya no necesitas el AuthController. Para gestionar los datos de la escuela, necesitas controladores de recursos (CRUD).

Para tu proyecto, la estructura ideal sería:

Autenticación (La Llave)
AuthController: Maneja el login de todos. No importa si eres profesor o estudiante, todos entran por la misma "puerta" (o podrías tener uno para Admin y otro para el resto si los formularios son muy distintos).

Gestión de Datos (El Trabajo)

Aquí es donde creas un controlador para cada entidad de tu lista:


Entidad         Controlador      ¿Qué hace?

Estudiantes   EstudianteController  Crear, editar, ver y borrar alumnos.

Profesores      ProfesorController      Gestionar los datos de los docentes.

Horarios       HorarioController        Asignar horas a las aulas.

Asignaturas     AsignaturaController    Listar y editar materias (Matemáticas, Historia, etc.).

Matrículas      MatriculaController     Inscribir a un estudiante en un curso.

Calificaciones    NotaController        Registrar los resultados de los exámenes.

*/



session_start(); //sirve para: 1. iniciar sesión en PHP. 2. usar $_SESSION. 3.mantener datos del usuario

require_once '../config/Database.php';
require_once '../models/usuario.php';
//Incluye (carga) archivos de PHP en el archivo actual.

/*
OPERADOR ??: Operador de fusión nula (null coalescing operator)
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


/*
Esa parte del código es el "interruptor de salida" de tu sistema. Es la lógica básica que permite a un usuario cerrar su sesión de forma segura.

*/
$action = $_GET['action'] ?? '';

if($action === 'logout') { 
    session_destroy();

    header("Location: ../login.php");
    exit();
}

header('Content-Type: application/json');


/*Esta parte del código es la fase de preparación o "booteo". Es donde tu aplicación establece los cimientos para poder hablar con la base de datos y manipular la información de los usuarios. 

Booting (short for "bootstrap") is the process of starting a computer or initializing a software system, loading the operating system, and preparing the machine for use.

1. new Database() (El Plano)
Aquí estás creando una instancia de tu clase de configuración de base de datos. Piensa en esto como sacar el manual de instrucciones y las credenciales (host, nombre de la DB, usuario y contraseña) que guardaste en un archivo aparte. Todavía no estás conectado, solo has preparado las herramientas.

2. $database->getConnection() (El Cable)
Aquí es donde ocurre la magia. Llamas a un método que abre la conexión real. Generalmente, esto devuelve un objeto PDO (PHP Data Objects) o un MySQLi.

Si la conexión tiene éxito, $db ahora es el "puente" activo hacia tu base de datos.

Si falla (por ejemplo, contraseña mal escrita), saltará directamente al bloque catch

3. new User($db) (El Obrero)
Aquí estás creando el objeto de tu Modelo de Usuario, pero fíjate en un detalle clave: le estás inyectando la conexión ($db).
Al pasarle $db al constructor de User, le estás diciendo: "Oye, clase User, aquí tienes la conexión que acabamos de abrir para que puedas hacer tus consultas (SELECT, INSERT, etc.)".

Resumen del flujo:
$database: Carga la configuración.

$db: Abre el túnel hacia los datos.

$user: Prepara al responsable de gestionar los datos del usuario usando ese túnel.
*/

try { 
    $database = new Database();
    $db = $database -> getConnection();
    $user = new User($db);

    /*
    Esta línea de código es una asignación de variable con validación de existencia. En PHP, se utiliza para recibir datos de un formulario de manera segura, evitando errores si el campo llega vacío.
    
    
    Aquí tienes el nombre técnico de cada parte:Desglose de la sentencia
    
    Elemento     Nombre Técnico      ¿Qué hace?$u       Variable de destino     Es el contenedor donde vas a guardar el dato para usarlo más tarde.
    =       Operador de asignación      Indica que el valor de la derecha se guardará en la variable de la izquierda.
    
    $_POST      Superglobal (Array)     Es una variable automática de PHP que contiene todos los datos enviados a través de un formulario con el método POST.
    
    ['username']        Clave o Índice (Key)        Es el nombre específico del campo name="username" que definiste en tu HTML.
    
    ??      Operador de fusión de nulo (Null Coalescing Operator)       Es un "atajo". Revisa si lo de la izquierda existe y no es nulo; si no existe, salta a lo de la derecha.
    
    ''      Valor por defecto (String vacío)        Es lo que se guardará en $u si el usuario no escribió nada o si el formulario falló.
    
    ;       Delimitador de instrucción      Indica que la línea de código ha terminado.
    */
    if($action === 'login') { 
        $u = $_POST['username'] ?? '';
        $p = $_POST['password'] ?? '';

        /*Esta es la línea donde ocurre la validación real. Aquí es donde tu controlador deja de recibir datos y le pide al "cerebro" (el Modelo) que haga el trabajo sucio de verificar si el usuario existe.
        
        $userData: Es la variable de retorno. Aquí se guardará lo que el método login nos devuelva (normalmente un array con los datos del usuario si tuvo éxito, o un false si falló).
        
        $user: Es la instancia del objeto (el Modelo User) que creaste antes con new User($db).
        
        ->: Es el operador de acceso a objetos. Se usa para llamar a funciones (métodos) dentro de una clase.
        
        login(...): Es el método (o función). Es un bloque de código dentro de tu clase User diseñado específicamente para buscar en la base de datos.

        ($u, $p): Son los argumentos o parámetros. Le estás pasando el nombre de usuario ($u) y la contraseña ($p) que capturaste de los $_POST.

        Cuando ejecutas esa línea, el flujo de tu programa salta al archivo donde definiste la clase User. Lo que sucede dentro de ese método login suele ser esto:

Consulta SQL: El objeto usa la conexión $db para hacer un SELECT * FROM usuarios WHERE username = :u.

Verificación: Si encuentra al usuario, extrae la contraseña encriptada de la base de datos.

Comparación: Usa password_verify($p, $password_db) para ver si coinciden.

Respuesta:

Si coinciden: Devuelve un array con el ID, nombre y rol del usuario.

Si no: Devuelve false o null.


En resumen: $userData = $user->login($u, $p); es la pregunta definitiva: "Oye, sistema de usuarios, ¿estos datos son válidos? Si lo son, dame la información de esa persona".

¿Ya tienes escrito el método login dentro de tu clase User o necesitas ayuda para estructurar esa función?
*/
        $userData = $user -> login($u, $p);

        if($userData) {
            $_SESSION['user_id']
        }
    }
}

?>