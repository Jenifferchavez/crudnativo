<?php
    //Escudo de seguridad: si la clase ya fue cargada, no la vuelva a declarar
    if(!class_exists('Employee')){
        class Employee{
            private $conn;
            public $idE, $fullname, $pos, $em, $hire;

            //El contructor
            public function __construct($db){
                $this -> conn = $db;
            }

            //Método para ver los registros o datos de la base de datos
            public function getEmployee(){
                //Crear la consulta
                $sql = "SELECT * FROM employees ORDER BY idEmployee DESC";
                return $this -> conn -> query($sql); //Query se usa para consultas simples, sin parámetros del usuario
            }

            //Método captura solo el id de el dato para cuando sea necesaio la edición de solo ese dato en particular
            public function getIdEmployee(){
                //Usar prepare para evitar SQL Injection
                $sql = "SELECT * FROM employee WHERE idEmployee = ?";
                $stmt = $this -> conn -> prepare($sql);
                $stmt -> execute([$this -> idE]);
                return $stmt -> fetch(PDO::FETCH_ASSOC);
            }

            //Método para registrar
            public function registerEmployee(){
                $sql = "INSERT INTO employees SET full_name = :fn, position=:ps, email=:em, hire_date=:hd, status=1";

                $stmt = $this -> conn -> prepare($sql);

                //Vamos a vilcular de manera sefura datos(bind) - bindParam


                return $stmt -> execute([
                    ':fn' => $this -> fullname,
                    ':ps' => $this -> pos,
                    ':em' => $this -> email,
                    ':hd' => $this -> hire,
                ]);
            }

            //Método para actualizar
            public function updateEmployees(){
                $sql = "UPDATE employees SET full_name = :fn, position = :ps, email = :em, hire_date = :hd WHERE idEmployee = :id";

                $stmt = $this -> conn -> prepare($sql);

                //Vamos a vilcular de manera sefura datos(bind) - bindParam


                return $stmt -> execute([
                    ':fn' => $this -> fullname,
                    ':ps' => $this -> pos,
                    ':em' => $this -> email,
                    ':hd' => $this -> hire,
                    ':id' => $this -> idE
                ]);
            }

            //Método para cambiar el estado (Activo/Inctivo). El operador NOT inverte 1 a 0 y viceversa en MySQL

            public function toggleStatus(){
                $sql = "UPDATE employees SET status = NOT status WHERE idEmployee = ?";
                $stmt = $this -> conn -> prepare($sql);
                return $stmt -> execute([$this ->idE]);
            }

            public function deleteEmployee(){
                $sql = "DELETE FROM employees WHERE idEmployee = ?";
                $stmt = $this -> conn -> prepare($sql);
                return $stmt -> execute([$this ->idE]);
            }

        }
    }
?>