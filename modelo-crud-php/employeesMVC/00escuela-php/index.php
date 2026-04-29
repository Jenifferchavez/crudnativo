<?php
    //index.php panel de controm principal

    session_start();

    //Seguridad verificamos si el usuario pasó por el login

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    require_once 'config/Database.php';
    require_once 'models/Employee.php';

    //iniciamos de la basa de datos
    $db = (new Database()) -> getConnection();
    $employee = new Employee($db);
    $stmt = $employee -> getEmployee();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOARD - EMPLOYEES CONTROL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" integrity="sha512-t4GWSVZO1eC8BM339Xd7Uphw5s17a86tIZIj8qRxhnKub6WoyhnrxeCIMeAqBPgdZGlCcG2PrZjMc+Wr78+5Xg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body{background-color: #f8f9fa}
        .sidebar{min-width:250px; height:100vh; background:#212529; color:white; pisition:sticky; top:0;}
        .nav-link{color: #adb5db; padding:15px; transition:0.3s;}
        .nav-link:hover{color:white; background:#343a40}
        .nav-link.active{color:white; background:#0d6efd}
    </style>
</head>
<body class="d-flex">
    <div class="sidebar shadow">
        <div class="p-4 text-center border-bottom border-secondary">
            <h5 class="fw-bold m-0 text-primary">Liqours Of The Dead</h5>
        </div>
        <nav class="nav flex-column mt-3">
            <a href="" class="nav-link active"><i class="fas fa-users me-2"></i>Employees</a>
            <a href="controllers/AuthController.php?action=logout" class="nav-link-text-danger mt-5"><i class="fas fa-sign-out alt me-2"></i>Logout</a>
        </nav>
    </div>
</body>
</html>