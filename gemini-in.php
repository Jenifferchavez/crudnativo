<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

// Cargar archivos necesarios para mostrar estadísticas en el dashboard
require_once 'config/Database.php';
$database = new Database();
$db = $database->getConnection();

// Consultas rápidas para los contadores del Dashboard
$countEstudiantes = $db->query("SELECT COUNT(*) FROM estudiantes")->fetchColumn();
$countProfesores = $db->query("SELECT COUNT(*) FROM profesores")->fetchColumn();
$countMaterias = $db->query("SELECT COUNT(*) FROM materias")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Escolar - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                    <a class="nav-link active" href="index.php"><i class="fas fa-home me-2"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="views/estudiantes.php"><i class="fas fa-user-graduate me-2"></i> Estudiantes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="views/profesores.php"><i class="fas fa-chalkboard-teacher me-2"></i> Profesores</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="views/materias.php"><i class="fas fa-book me-2"></i> Materias</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="views/matriculas.php"><i class="fas fa-file-signature me-2"></i> Matrículas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="views/calificaciones.php"><i class="fas fa-star me-2"></i> Calificaciones</a>
                </li>
            </ul>
            <hr>

            <a href="controllers/AuthController.php?action=logout" class="btn btn-danger w-100 mt-4">
                <i class="fas fa-sign-out-alt me-2"></i> Salir
            </a>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['username']); ?></h1>
            </div>

            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card card-counter bg-primary text-white mb-4 shadow">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-user-graduate fa-3x opacity-50"></i>
                            <div class="ms-auto text-end">
                                <h3><?php echo $countEstudiantes; ?></h3>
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
                                <h3><?php echo $countProfesores; ?></h3>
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
                                <h3><?php echo $countMaterias; ?></h3>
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
                                <a href="views/matriculas.php" class="list-group-item list-group-item-action py-3">
                                    <i class="fas fa-plus-circle d-block mb-2 text-primary fa-2x"></i>
                                    Nueva Matrícula
                                </a>
                                <a href="views/calificaciones.php" class="list-group-item list-group-item-action py-3">
                                    <i class="fas fa-edit d-block mb-2 text-success fa-2x"></i>
                                    Registrar Notas
                                </a>
                                <a href="views/estudiantes.php" class="list-group-item list-group-item-action py-3">
                                    <i class="fas fa-users d-block mb-2 text-info fa-2x"></i>
                                    Ver Listados
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>