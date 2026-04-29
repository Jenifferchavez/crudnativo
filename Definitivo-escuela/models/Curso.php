<?php
if (!class_exists('Curso')) {
  class Curso {
    private $conn;
    public $idCurso, $idMateria, $idProfesor, $periodo, $anio, $cupoMax;

    public function __construct($db) {
      $this -> conn = $db;
    }

    public function read() {
      $sql = "SELECT c.*, m.nombre_materia, u.nombre as nombre_profesor, u.apellido as apellido_profesor FROM cursos c INNER JOIN materias m ON c.materia_id = m.id_materia INNER JOIN profesores p ON c.profesor_id = p.id_profesor INNER JOIN usuarios u ON p.usuario_id = u.id_user ORDER BY c.id_curso DESC";
      return $this -> conn -> query($sql);
    }

    public function readOne() {
      $stmt = $this -> conn -> prepare("SELECT * FROM cursos WHERE id_curso = ?");
      $stmt -> execute([$this -> idCurso]);
      return $stmt -> fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
      $sql = "INSERT INTO cursos SET materia_id = :mid, profesor_id = :pid, periodo = :per, anio = :anio, cupo_max = cupo, STATUS = 1";
            
      $stmt = $this -> conn -> prepare($sql);

      return $stmt -> execute([
        ':mid'  => $this -> idMateria,
        ':pid'  => $this -> idProfesor,
        ':per'  => $this -> periodo,
        ':anio' => $this -> anio,
        ':cupo' => $this -> cupoMax
            ]);
    }

    public function update() {
      $sql = "UPDATE cursos SET materia_id = :mid, profesor_id = :pid, periodo = :per, anio = :anio, cupo_max = :cupo, WHERE id_curso = :id";
            
      $stmt = $this -> conn -> prepare($sql);

      return $stmt -> execute([
        ':mid'  => $this -> idMateria,
        ':pid'  => $this -> idProfesor,
        ':per'  => $this -> periodo,
        ':anio' => $this -> anio,
        ':cupo' => $this -> cupo_max,
        ':id'   => $this -> idCurso
      ]);
    }

    public function toggleStatus() {
      $stmt = $this -> conn -> prepare("UPDATE cursos SET status = NOT status WHERE id_curso = ?");
      return $stmt -> execute([$this -> idCurso]);
    }
  }
}
?>