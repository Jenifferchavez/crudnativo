<?php
    /*
    Crear la clase u objeto Database: encargado de establecer la conexión con MySQL usando PDO (PHP Data Objects)
    */

    class Database{
        //atributos
        private $host = "localhost";
        private $db_name = "employeesmvc";
        private $username = "root";
        private $password = "";
        public $conn;

        /* Crear y retornar la conexión a la base de datos*/

        //Método
        public function getConnection(){
            $this -> conn = null;

            try{
                //DSN: (data source name: se encarga de definit el tipo de base de datos, host y el nombre de la base de datos)
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this -> db_name . ";charset=utf8mb4";

                //Este es el error fatal 
                $this -> conn = new PDO($dsn, $this -> username, $this -> password);
                //creamos la instancia de PDO(Llamado)
                $this -> conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }catch(PDOException $e){
                //Si la conexion falla, se registra en el log del servidor
                error_log("Error de conexión: " . $e -> getMessage());
            }
            
            return $this -> conn;
        }
    }
?>