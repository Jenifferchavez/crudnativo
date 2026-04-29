<?php
//escudo de seguridad: si la clase ya fue cargada, no la vuelvas a declarar
if(!class_exists('Employee')){
    class Employee{
        private $conn;
        public $idE, $fullname, $pos, $em, $hire;

        //el contructor
        public function __construct($db){
            $this -> conn = $db;
        }

        //método para ver los registros o datos de la base de datos
        public function getEmployee(){
            //crear la consulta
            $sql = "SELECT * FROM employees ORDER BY idEmployee DESC";
            return $this -> conn -> query($sql); //query se usa para consultas simples sin parámetros del usuario
        }

        //método captura solo el id de el dato para cuando sea necesario la edición de solo ese dato en particular
        public function getIdEmployee(){
            //usar prepare para evitar SQL Injection
            $sql = "SELECT * FROM employees WHERE idEmployee = ?";
            $stmt = $this -> conn -> prepare($sql);
            $stmt -> execute([$this -> idE]);
            return $stmt -> fetch(PDO::FETCH_ASSOC);
        }

        //método para registrar
        public function registerEmployees(){
            $sql ="INSERT INTO employees SET full_name = :fn, position=:ps, email=:em, hire_date=:hd, status=1";

            $stmt = $this -> conn -> prepare($sql);

            //vamos a vincular de manera segura datos(bind) - bindParam
            //bindParam(1, $this -> fullname);

            return $stmt -> execute([
                ':fn' => $this -> fullname,
                ':ps' => $this -> pos,
                ':em' => $this -> email,
                ':hd' => $this -> hire,
            ]);
        }

        //método para actualizar
        public function updateEmployees(){
            $sql ="UPDATE employees SET full_name = :fn, position = :ps, email=:em, hire_date = :hd WHERE idEmployee = :id";

            $stmt = $this -> conn -> prepare($sql);

            //vamos a vincular de manera segura datos(bind) - bindParam
            //bindParam(1, $this -> fullname);

            return $stmt -> execute([
                ':fn' => $this -> fullname,
                ':ps' => $this -> pos,
                ':em' => $this -> email,
                ':hd' => $this -> hire,
                ':id' => $this -> idE,
            ]);
        }

        //método para cambiar el estado (Activo/Inactivo). El operador NOT invierte 1 a 0 y viceversa en MySQL

        public function toggleStatus(){
            $sql ="UPDATE employees SET status = NOT status WHERE idEmployee = ?";
            $stmt = $this -> conn -> prepare($sql);
            return $stmt -> execute([$this->idE]);
        }

        //método para borrar
        public function deleteEmployee(){
            $sql ="DELETE FROM employees WHERE idEmployee = ?";
            $stmt = $this -> conn -> prepare($sql);
            return $stmt -> execute([$this->idE]);
        }
    }
}
?>