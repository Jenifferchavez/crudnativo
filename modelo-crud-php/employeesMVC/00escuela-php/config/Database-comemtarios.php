<?php

/*Clase Database: Encargada de establecer la conexión con MySQL usando PDO */
class Database{
  //CREDENCIALES DE CONEXIÓN
  private $host ="localhost";
  private $db_name = "escuela";
  private $username = "root";
  private $password = "";
  public $conn;

  /*CREA Y RETORNA LA CONEXIÓN A LA BASE DE DATOS. */

  public function getConnection(){
    $this -> conn = null; //se inicia con 'null' para que siempre se inicie una conexión limpia.

    try{
      /*
      DSN = Data Source Name: Es básicamente una cadena de conexión que le dice a PHP: “conéctate a esta base de datos, en este servidor, con estas características”.
      Esta define el tipo de base de datos, host y nombre de la BD.
      */
      $dsn = "mysql:host=" . $this -> host .";dbname=" . $this -> db_name . ";charset=utf8mb4"; //lo que está entre comillas es porque es información que no cambia. Además, el orden no es al azar, PDO espera el DSN con este formato: 'mysql:host=...;dbname=...;charset=...'

      
/*=============================================================*/ 
      /*Aquí es donde realmente se conecta a la base de datos
                  PDO - PHP Data Objects
      Es una extensión de PHP (una herramienta incluida en PHP). Es una clase que sirve para: conectar y trabajar con bases de datos de forma estándar.

      ¿Para qué sirve? 
      1. conectarte a MySQL, PostgreSQL, SQLite, etc.
      2. hacer SELECT, INSERT, UPDATE, DELETE
      3. manejar errores
      4. prevenir ataques como SQL Injection*/
      $this -> conn = new PDO($dsn, $this -> username, $this -> password); /*Primero: se guarda la conexión dentro de la variable 'conn'
      Después, new PDO($dsn → dónde está la base de datos, $this->username → usuario de la BD, $this->password → contraseña) “crea una nueva conexión a la base de datos con estos datos ” 

      '->' es como decir: “usa los valores que están guardados dentro del objeto actual”, es decir la información guardada en las variables definidas en la parte inicial del este código.

      todo esto quiere decir “Crea una conexión a la base de datos usando estos datos y guárdala en $conn”.

      */

/*=============================================================*/
      //“si ocurre un error, lanza una excepción (error fuerte), no te quedes callado”
      $this -> conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    }catch(PDOException $e){ //Si algo falla en el try, PHP “salta” automáticamente al catch y guarda el error en una variable, en este caso llamada '$e' (puede ser llamada de cualquier forma).

    error_log("Error de conexión: " . $e -> getMessage());
    /*error_log(...): sirve para
    1.guardar errores internamente
    2.no mostrarlos al usuario
    3.depurar de forma segura 
    
    getMessage(): extrae el mensaje descriptivo del error.*/

    }

    return  $this -> conn;
  }


/* 
=============== SCRIPT COMPLETO =================
Esta clase contiene estos datos que vas a necesitar.

Inicia LIMPIANDO todo, que no queden restos de sesiones pasadas. Después INTENTA conectarte con un a la base de datos con un $dsn. Vas a necesitar la localización, el nombre de la base, y estas caracteristicas. Ahora, sí REALIZA la conexión y guardala en $conn, lo vas a hacer con un nuevo PDO y ahí vas a necesitar la localización y nombre que está en $dsn, además de las credenciales de usuario y contraseña que tiene esa base de datos y quedaron registrador al inicio del código.

Si algo sale ml, muestramelo con los setAttribute 'ATTR_ERRMODE', personalizalo con ERRMODE_EXCEPTION, y guardalo en una variable $e para luego econtrarlo y ver el mensaje.

Finaliza devolviendo todo eso a la conexión
*/
}
?>