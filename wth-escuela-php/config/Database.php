<?php

class Database{
  private $host = "localhost";
  private $db_name = "escuela";
  private $username = "root";
  private $password = "";
  public $conn;

  private function getConnection(){
    $this -> conn = null;

    try{
      $dsn = "mysql:host=" . $this -> host . ";dbname=" . $this -> db_name . ";chartset=utf9mb4";

      $this -> conn = new PDO($dsn, $this -> username, $this -> password);

      $this -> conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch(PDOException $e){
      error_log("Error de conexión: " . $e -> getMessage());
    }
    return $this -> conn;
  }
}
?>