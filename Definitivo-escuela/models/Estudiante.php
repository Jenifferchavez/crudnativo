<?php

if (!class_exists('Estudiante')) {
  class Estudiante {
    private $conn;
    public $idEstudiante, $username, $fechaNac, $telefono, $direccion, $fechaIngreso;

    public function __construct($db) {
      $this -> conn = $db;
    }

    public function read() {
      $sql = "SELECT e.*, u.nombre, u.apellido, u.email FROM estudiantes e INNER JOIN usuarios u ON e.usuario_id = u.id_user ORDER BY e.id_estudiante DESC";
      return $this -> conn -> query($sql);
    }

    public function readOne() {
      $sql = "SELECT e.*, u.nombre, u.apellido, u.email FROM estudiantes e INNER JOIN usuarios u ON e.usuario_id = u.id_user WHERE e.id_estudiante = ?";
      $stmt = $this -> conn -> prepare($sql);
      $stmt -> execute([$this -> id_estudiante]);
      return $stmt -> fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
      $sql = "INSERT INTO estudiantes SET usuario_id = :uid, fecha_nacimiento = :fn, telefono = :tel, direccion = :dir, fecha_ingreso = :fi, STATUS = 1";

      $stmt = $this -> conn -> prepare($sql);

      return $stmt -> execute([
        ':uid' => $this -> usuario_id,
        ':fn'  => $this -> fechaNac,
        ':tel' => $this -> telefono,
        ':dir' => $this -> direccion,
        ':fi'  => $this -> fechaIngreso
        ]);
      }

      public function update() {
        $sql = "UPDATE estudiantes SET fecha_nacimiento = :fn, telefono = :tel, direccion = :dir, fecha_ingreso = :fi WHERE id_estudiante = :id";

        $stmt = $this -> conn -> prepare($sql);

        return $stmt -> execute([
          ':uid' => $this -> username,
          ':fn'  => $this -> fechaNac,
          ':tel' => $this -> telefono,
          ':dir' => $this -> direccion,
          ':fi'  => $this -> fechaIngreso,
          ':id'  => $this -> idEstudiante
        ]);
      }

      public function toggleStatus() {
        $stmt = $this -> conn -> prepare("UPDATE estudiantes SET STATUS = NOT STATUS WHERE id_estudiante = ?");
        return $stmt -> execute([$this -> idEstudiante]);
      }
  }
}


?>