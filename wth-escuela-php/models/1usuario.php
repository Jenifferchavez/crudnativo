<?php
    //Crear el objeto o clase
    class User{
        //Atributos
        private $conn; //Variable para compartir la conexión

        //Constructor: se ejecuta automaticamente al crear el objeto User
        public function __construct($db){
            $this -> conn = $db; //Asignando la conexión recibida a la variable
        }

        //Nuestro primer metodo para validar los usuarios
        public function login($username,$password){
            //Preparamos la consulta SQL. Solo usamos columnas que existen el la base de datos
            $query = "SELECT idUser, username, password FROM users WHERE username = ? LIMIT 1";

            try {
                //Preparamos la sentencia para evitar inyeccions SQL
                $stmt = $this -> conn -> prepare($query);
                //Ejecutamos pasando el nombre de usuario que viene del formulario 
                $stmt -> execute([$username]);
                //Obtenemos el resultado cómo un arreglo asociativo
                $user = $stmt -> fetch(PDO::FETCH_ASSOC);

                //Verificamos si existe el usuario
                if(!$user){
                    return false; //Usuario no existe
                }

                $storedPassword = $user['password'] ?? '';
                
                //Verificar si la contraseña está hasheada o es texto plano
                //Las contraseñas hasheadas comienzan con $ (bcrypt, argon2, etc)
                if(strpos($storedPassword, '$') === 0){
                    //Es una contraseña hasheada, usar password_verify
                    if(password_verify($password, $storedPassword)){
                        return $user;
                    }
                }else{
                    //Es texto plano, comparación directa
                    if($password === trim($storedPassword)){
                        return $user;
                    }
                }
                
                return false; //Contraseña incorrecta
            } catch (PDOException $e) {
                return false; //Error de base de datos
            }
        }
    }
?>