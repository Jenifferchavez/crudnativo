<?php

class Usuario {
  private $conn;
  private $table_name = "usuarios";

  public $id_user, $nombre, $apellido, $email, $password, $rol, $status, $username;

  public function __construct($db) {
    $this -> conn = $db;
  }

  public function login($username, $password) {
    $query = "SELECT id_user, username, PASSWORD, rol, nombre FROM " . $this -> table_name . " WHERE username = ? AND rol = 'Admin' LIMIT 1";
    $stmt = $this -> conn -> prepare($query);
    $stmt -> execute([$username]);
    $user = $stmt -> fetch(PDO::FETCH_ASSOC);

    if($user && $password === $user['PASSWORD']) {
      return $user;
    }
    return false;
  }

  public function create($nombre, $apellido, $em, $password, $rol, $status, $username) {
    $query = "INSERT INTO " . $this -> table_name . "(nombre, apellido, email, PASSWORD, rol, STATUS, username) VALUES (?, ?, ?, ?, ?, ?, ?)";
  
    try {
      $stmt = $this -> conn -> prepare($query);
      if($stmt -> execute([$nombre, $apellido, $em, $password, $rol, $status, $username])) {
        return $this -> conn -> lastInsertId();
      }
      return false;
    } catch (PDOException $e){
      return false;
    }
  }

  public function read() {
    $query = "SELECT * FROM " . $this -> table_name . " ORDER BY id_user DESC";
    return $this -> conn -> query($query);
  }

  public function readOne() {
    $query = "SELECT * FROM " . $this -> table_name . " WHERE id_user = ?";
    $stmt = $this -> conn -> prepare($query);
    $stmt -> execute([$this -> id_user]);
    return $stmt -> fetch(PDO::FETCH_ASSOC);
  }

  public function update() {
    $query = "UPDATE " . $this -> table_name . " SET nombre = ?, apellido = ?, email = ?, PASSWORD = ?, rol = ?, STATUS = ? WHERE id_user = ?";
    $stmt = $this -> conn -> prepare($query);
    return $stmt -> execute([$this -> nombre, $this -> apellido, $this -> email, $this -> password, $this -> rol, $this -> status, $this -> id_user]);
  }

  public function delete() {
    $query = "UPDATE " . $this -> table_name . " SET STATUS = 0 WHERE id_user = ?";
    $stmt = $this -> conn -> prepare($query);
    return $stmt -> execute([$this -> id_user]);
  }

}