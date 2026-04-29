<?php
session_start();

if(!isset($_SESSION['id_user'])) {
  header("Location: login.php");
  exit();
}

require_once 'config/Database.php';

$database = new Database();
$db = $database -> getConnection();

$NumEstudiantes = $db -> query("SELECT COUNT(*) FROM estudiantes") -> fetchColumn();
$NumProfesores = $db -> query("SELECT COUNT(*) FROM profesores") -> fetchColumn();
$NumMaterias = $db -> query("SELECT COUNT(*) FROM materias") -> fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema Escolar - Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" integrity="sha512-t4GWSVZO1eC8BM339Xd7Uphw5s17a86tIZIj8qRxhnKub6WoyhnrxeCIMeAqBPgdZGlCcG2PrZjMc+Wr78+5Xg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <style>
     body { background-color: #f8f9fa; }
     .sidebar { min-height: 100vh; background: #212529; color: white; }
     .nav-link { color: #adb5bd; }
     .nav-link:hover, .nav-link.active { color: white; background: #343a40; }
     .card-counter { border-radius: 15px; transition: transform 0.3s; }
     .card-counter:hover { transform: translateY(-5px); }
    </style>

</head>

<body>
  <div class="container-fluid">
    <div class="row">
      <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3">
        <h4 class="text-center mb-4"><i class="fas fa-school me-2"></i>Escuela</h4>

        <hr>
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link active" href="index.php"><i class="fas fa-home me-2"></i>Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="views/Estudiantes.php"><i class="fas fa-user-graduate me-2"></i> Estudiantes</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="views/Profesores.php"><i class="fas fa-chalkboard-teacher me-2"></i> Profesores</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="views/Materias.php"><i class="fas fa-book me-2"></i> Materias</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="views/Cursos.php"><i class="fas fa-chalkboard-user me-2"></i> Cursos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="views/Horarios.php"><i class="fas fa-user-clock me-2"></i> Horarios</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="views/Matriculas.php"><i class="fas fa-file-signature me-2"></i> Matrículas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="views/Calificaciones.php"><i class="fas fa-star me-2"></i> Calificaciones</a>
          </li>
        </ul>
        <hr>

        <a href="controllers/AuthController.php?action=logout" class="btn btn-danger w-100 mt-4">
        <i class="fas fa-sign-out-alt me-2"></i>Salir</a>
      </nav>

      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Bienvenido, <span class="text-primary"><?= htmlspecialchars($_SESSION['nombre']) ?></span></h1>
        </div>

        <div class="row mt-4">
          <div class="col-md-4">
            <div class="card card-counter bg-primary text-white mb-4 shadow">
              <div class="card-body d-flex align-items-center">
                <i class="fas fa-user-graduate fa-3x opacity-50"></i>
                <div class="ms-auto text-end">
                  <h3><?= $NumEstudiantes; ?></h3>
                  <p class="mb-0">Estudiantes</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card card-counter bg-success text-white mb-4 shadow">
              <div class="card-body d-flex align-items-center">
                <i class="fas fa-chalkboard-teacher fa-3x opacity-50"></i>
                <div class="ms-auto text-end">
                  <h3><?= $NumProfesores; ?></h3>
                  <p class="mb-0">Profesores</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card card-counter bg-warning text-dark mb-4 shadow">
              <div class="card-body d-flex align-items-center">
                <i class="fas fa-book fa-3x opacity-50"></i>
                <div class="ms-auto text-end">
                  <h3><?= $NumMaterias ; ?></h3>
                  <p class="mb-0">Materias</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-4">
          <div class="col-12">
            <div class="card shadow-sm">
              <div class="card-header bg-white">
                <h5 class="mb-0">Acciones del Sistema</h5>
              </div>
              <div class="card-body">
                <div class="list-group list-group-horizontal-md text-center">
                  <a href="views/Matriculas.php" class="list-group-item list-group-item-action py-3 d-flex flex-column justify-content-center align-items-center"><i class="fas fa-plus-circle d-block mb-2 text-primary fa-2x"></i>Nueva Matrícula</a>

                  <a href="views/Calificaciones.php" class="list-group-item list-group-item-action py-3 d-flex flex-column justify-content-center align-items-center"><i class="fas fa-edit d-block mb-2 text-success fa-2x"></i>Registrar Notas</a>

                  <a href="views/Estudiantes.php" class="list-group-item list-group-item-action py-3 d-flex flex-column justify-content-center align-items-center"><i class="fas fa-users d-block mb-2 text-info fa-2x"></i>Ver Listados</a>
              </div>
            </div>
          </div>
        </div>
    </main>
  </div>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.min.js" integrity="sha512-3dZ9wIrMMij8rOH7X3kLfXAzwtcHpuYpEgQg1OA4QAob1e81H8ntUQmQm3pBudqIoySO5j0tHN4ENzA6+n2r4w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>