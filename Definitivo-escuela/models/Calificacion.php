<?php

if (!class_exists('Calificacion')) {
    class Calificacion {
        private $conn;
        public $idCalificacion, $idMatricula, $nota1, $nota2, $nota3, $notaFinal, $definitiva, $observaciones;

        public function __construct($db) {
            $this -> conn = $db;
        }

        public function read() {
          $sql = "SELECT c.*, u.nombre, u.apellido, mat.nombre_materia FROM calificaciones c INNER JOIN matriculas m ON c.matricula_id = m.id_matricula INNER JOIN estudiantes e ON m.estudiante_id = e.id_estudiante INNER JOIN usuarios u ON e.usuario_id = u.id_user INNER JOIN cursos cur ON m.curso_id = cur.id_curso INNER JOIN materias mat ON cur.materia_id = mat.id_materia ORDER BY c.id_calificacion DESC";
          return $this->conn->query($sql);
        }

        public function readOne(){
          $sql = "SELECT * FROM calificaciones WHERE id_calificacion = ?";
          $stmt = $this -> conn -> prepare($sql);
          $stmt -> execute([$this -> id_calificacion]);
          return $stmt -> fetch(PDO::FETCH_ASSOC);
        }

        public function create() {
          $sql = "INSERT INTO calificaciones SET matricula_id = :mid, nota_1 = :n1, nota_2 = :n2, nota_3 = :n3, nota_final = :nf, definitiva = :def, observaciones = :obs";

          $stmt = $this -> conn -> prepare($sql);

          return $stmt -> execute([
                ':mid' => $this -> idMatricula,
                ':n1'  => $this -> nota1,
                ':n2'  => $this -> nota2,
                ':n3'  => $this -> nota3,
                ':nf'  => $this -> notaFinal,
                ':def' => $this -> definitiva,
                ':obs' => $this -> observaciones
            ]);
        }

        public function update() {
            $sql = "UPDATE calificaciones SET nota_1 = :n1, nota_2 = :n2, nota_3 = :n3, nota_final = :nf, definitiva = :def, observaciones = :obs WHERE id_calificacion = :id";

            $stmt = $this -> conn -> prepare($sql);

            return $stmt -> execute([
                ':n1'  => $this -> nota1,
                ':n2'  => $this -> nota2,
                ':n3'  => $this -> nota3,
                ':nf'  => $this -> notaFinal,
                ':def' => $this -> definitiva,
                ':obs' => $this -> observaciones,
                ':id'  => $this -> idCalificacion
            ]);
        }

        //NO SE CREA FUNCIÓN DE TOGGLESTATUS PORQUE NO HAY ESTADOS EN CALIFICACIONES???
    }
}