<?php
// Escudo de seguridad: Si la clase ya fue cargada, no la vuelvas a declarar.

if (!class_exists('Employee')){
  class Employee {
    private $conn;
    public $idE, $fullname, $pos, $em, $hiring_date;

    //EL CONSTRUCTOR
    public function __construct($db) {
      $this -> conn = $db;
    }

    //MÉTODO PARA VER LOS REGISTROS O DATOS DE LA BASE DE DATOS
    public function read() {
      return $this->conn->query("SELECT * FROM employees ORDER BY idEmployee DESC");
    }

    /*MÉTODO CAPTURA SOLO EL ID DEL DATO PARA CUANDO SEA NECESARIO LA EDICIÓN DE SOLO ESE DATO EN PARTICULAR */
    public function readOne() {
      $stmt = $this->conn->prepare("SELECT * FROM employees WHERE idEmployee = ?");
      $stmt -> execute([$this -> idE]);
      return $stmt -> fetch(PDO::FETCH_ASSOC);
    }

    //MÉTODO PARA REGISTRAR
    public function create() {
      $sql = "INSERT INTO employees SET full_name=:fn, position=:ps, email=:em, hiring_date=:hd, status=1";

      $stmt = $this -> conn -> prepare($sql);

      //vamos a vincular de manera segura datos(bind) - bindParam
      //bindParam(1, $this -> fullname);

      return $stmt -> execute([
        ':fn' => $this -> fullname,
        ':ps' => $this -> pos,
        ':em' => $this -> em,
        ':hd' => $this -> hiring_date
      ]);
    }

    //MÉTODO PARA ACTUALIZAR
    public function update() {
      $sql ="UPDATE employees SET full_name = :fn, position = :ps, email=:em, hiring_date = :hd WHERE idEmployee = :id";

      $stmt = $this -> conn -> prepare($sql);

      //vamos a vincular de manera segura datos(bind) - bindParam
      //bindParam(1, $this -> fullname);

      return $stmt -> execute([
        ':fn' => $this -> fullname,
        ':ps' => $this -> pos,
        ':em' => $this -> em,
        ':hd' => $this -> hiring_date,
        ':id' => $this -> idE
      ]);
    }

    //MÉTODO PARA CAMBIAR EL ESTADO (ACTIVO/INACTIVO) El operador NOT invierte 1 a 0 y viceversa en MySQL

    public function toggleStatus() {
      $stmt = $this -> conn -> prepare("UPDATE employees SET status = NOT status WHERE idEmployee = ?");
      return $stmt -> execute([$this->idE]);
    }
  }
}



?>