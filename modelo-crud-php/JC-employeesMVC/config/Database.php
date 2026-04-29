<?php

class Database{
  private $host = "localhost";
  private $db_name = "employeesmvc";
  private $username = "root";
  private $password = "";
  public $conn;

  public function getConnection() {
    $this -> conn = null;
    
    try{
      $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";

      $this->conn = new PDO($dsn, $this->username, $this->password);

       $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    } catch(PDOException $exception) {
      error_log("Error de conexión: " . $exception->getMessage());

  }
  return $this->conn;
}

}

?>