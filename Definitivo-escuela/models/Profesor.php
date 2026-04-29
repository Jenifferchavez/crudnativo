<?php

if (!class_exists('Profesor')) {
  class Profesor {
    private $conn;
    public $idProfesor, $username, $asignatura, $telefono;

    public function __construct($db) {
      $this -> conn = $db;
    }


    public function read() {
      $sql = "SELECT p.*, u.nombre, u.apellido, u.email FROM profesores p INNER JOIN usuarios u ON p.usuario_id = u.id_user ORDER BY p.id_profesor DESC";
      return $this -> conn -> query($sql);
    } 


    public function readOne() {
      $sql = "SELECT p.*, u.nombre, u.apellido, u.email FROM profesores p INNER JOIN usuarios u ON p.usuario_id = u.id_user WHERE p.id_profesor = ?"; 
      $stmt = $this -> conn -> prepare($sql);
      $stmt -> execute([$this -> id_profesor]);
      return $stmt -> fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
      $sql = "INSERT INTO profesores SET usuario_id = :uid, asignatura = :asig, telefono = :tel, STATUS = 1";

      $stmt = $this -> conn -> prepare($sql);

      return $stmt -> execute([
        ':uid'  => $this -> usuario_id,
        ':asig' => $this -> asignatura,
        ':tel'  => $this -> telefono
      ]);
    }

    public function update() {
      $sql = "UPDATE profesores SET asignatura = :asig, telefono = :tel WHERE id_profesor = :id";

      $stmt = $this -> conn -> prepare($sql);

      return $stmt -> execute([
        ':asig' => $this -> asignatura,
        ':tel'  => $this -> telefono,
        ':st'   => $this -> status,
        ':id'   => $this -> idProfesor
        ]);
      }

      public function toggleStatus() {
        $stmt = $this -> conn -> prepare("UPDATE profesores SET STATUS = NOT STATUS WHERE id_profesor = ?");
        return $stmt -> execute([$this -> idProfesor]);
        }
    }
}

?>
