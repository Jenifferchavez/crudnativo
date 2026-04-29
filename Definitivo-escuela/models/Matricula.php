<?php

if (!class_exists('Matricula')){
  class Matricula {
    private $conn;
    public $id_matricula, $estudiante_id, $curso_id, $fecha, $status;

    public function __construct($db) {
      $this->conn = $db;
    }

    public function read() {
      $sql = "SELECT m.*, u.nombre, u.apellido, c.nombre_curso FROM matriculas m INNER JOIN estudiantes e ON m.estudiante_id = e.id_estudiante INNER JOIN usuarios u ON e.usuario_id = u.id_user INNER JOIN cursos c ON m.curso_id = c.id_curso ORDER BY m.id_matricula DESC";
      return $this->conn->query($sql);
    }

    public function readOne() {
      $sql = "SELECT * FROM matriculas WHERE id_matricula = ?";
      $stmt = $this->conn->prepare($sql);
      $stmt->execute([$this->id_matricula]);
      return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
      $sql = "INSERT INTO matriculas SET estudiante_id = :eid, curso_id = :cid, fecha = :fec, STATUS = :st";

      $stmt = $this->conn->prepare($sql);

      return $stmt->execute([
        ':eid' => $this->estudiante_id,
        ':cid' => $this->curso_id,
        ':fec' => $this->fecha,
        ':st'  => $this->status
        ]);
      }

      public function update() {
        $sql = "UPDATE matriculas SET estudiante_id = :eid, curso_id = :cid, fecha = :fec, STATUS = :st WHERE id_matricula = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
          ':eid' => $this->estudiante_id,
          ':cid' => $this->curso_id,
          ':fec' => $this->fecha,
          ':st'  => $this->status,
          ':id'  => $this->id_matricula
        ]);
      }

      public function toggleStatus() {
        $stmt = $this->conn->prepare("UPDATE matriculas SET STATUS = NOT STATUS WHERE id_matricula = ?");
        return $stmt->execute([$this->id_matricula]);
      }
    }
}

?>
