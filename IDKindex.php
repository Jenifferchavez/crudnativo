<?php
session_start();

// SEGURIDAD: Cambiado a 'id_user' que es como lo definimos en el login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/Database.php';
require_once 'models/Usuario.php';
require_once 'models/Estudiante.php';

$db = (new Database())->getConnection();
$estudianteObj = new Estudiante($db);
$stmt = $estudianteObj->read(); // El read() que tiene el JOIN con usuarios
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGA - Control de Estudiantes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .sidebar { min-width: 250px; height: 100vh; background: #1a1d20; color: white; position: sticky; top: 0; }
        .nav-link { color: #adb5bd; padding: 15px; border-radius: 5px; margin: 0 10px; }
        .nav-link:hover, .nav-link.active { color: white; background: #0d6efd; }
    </style>
</head>
<body class="d-flex">

<div class="sidebar shadow">
    <div class="p-4 text-center border-bottom border-secondary">
        <h5 class="fw-bold m-0 text-info">SGA ACADÉMICO</h5>
    </div>
    <nav class="nav flex-column mt-3">
        <a class="nav-link active" href="index.php"><i class="fas fa-user-graduate me-2"></i>Estudiantes</a>
        <a class="nav-link" href="profesores.php"><i class="fas fa-chalkboard-teacher me-2"></i>Profesores</a>
        <a class="nav-link" href="matriculas.php"><i class="fas fa-file-signature me-2"></i>Matrículas</a>
        <a class="nav-link" href="notas.php"><i class="fas fa-star me-2"></i>Calificaciones</a>
        <a href="controllers/AuthController.php?action=logout" class="nav-link text-danger mt-5">
            <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a>
    </nav>
</div> 

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Panel de Estudiantes, <span class="text-primary"><?= htmlspecialchars($_SESSION['nombre']) ?></span></h4>
        <button class="btn btn-primary shadow-sm" onclick="openModal()">
            <i class="fas fa-plus me-2"></i> Nuevo Estudiante
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover m-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Nombre Completo</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Fecha Ingreso</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td class="ps-4"><?= $row['id_estudiante'] ?></td>
                        <td class="fw-bold"><?= $row['nombre'] . " " . $row['apellido'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['telefono'] ?></td>
                        <td><?= $row['fecha_ingreso'] ?></td>
                        <td>
                            <span class="badge rounded-pill <?= $row['STATUS'] ? 'bg-success' : 'bg-secondary'?>">
                                <?= $row['STATUS'] ? 'Activo' : 'Inactivo'?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button onclick="openModal(<?= $row['id_estudiante'] ?>)" class="btn btn-sm btn-info text-white"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteEst(<?= $row['id_estudiante'] ?>)" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="estModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="estForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Nuevo Estudiante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_estudiante" id="estId">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Nombre</label>
                            <input type="text" name="nombre" id="estNombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Apellido</label>
                            <input type="text" name="apellido" id="estApellido" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Nombre de Usuario (Login)</label>
                            <input type="text" name="username" id="estUser" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Contraseña</label>
                            <input type="password" name="password" id="estPass" class="form-control" placeholder="Dejar vacío para no cambiar">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" id="estEmail" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Teléfono</label>
                            <input type="text" name="telefono" id="estTel" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Fecha Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" id="estNac" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Dirección</label>
                        <input type="text" name="direccion" id="estDir" class="form-control">
                    </div>

                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" name="status" id="estStatus" value="1" checked>
                        <label class="form-check-label">Estudiante Activo</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Estudiante</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let myModal;
let estForm;

document.addEventListener('DOMContentLoaded', function() {
    myModal = new bootstrap.Modal(document.getElementById('estModal'));
    estForm = document.getElementById('estForm');

    estForm.onsubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData(estForm);
        if(!formData.has('status')) formData.append('status', '0');

        try {
            const resp = await fetch('controllers/EstudianteController.php?action=save', {
                method: 'POST',
                body: formData
            });
            const res = await resp.json();
            if(res.status === 'success') {
                Swal.fire('¡Logrado!', 'Datos guardados correctamente', 'success').then(() => location.reload());
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        } catch (err) {
            Swal.fire('Error', 'No se pudo conectar con el controlador', 'error');
        }
    }
});

function openModal(id = null) {
    estForm.reset();
    document.getElementById('estId').value = id || '';
    document.getElementById('modalTitle').innerText = id ? 'Editar Estudiante' : 'Nuevo Estudiante';
    
    if (id) {
        // Aquí podrías hacer un fetch a un endpoint que use readOne() 
        // o capturar los datos de la fila como hacías antes.
    }
    myModal.show();
}

function deleteEst(id) {
    Swal.fire({
        title: '¿Eliminar estudiante?',
        text: "Se borrará también su cuenta de usuario.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar'
    }).then(async (result) => {
        if (result.isConfirmed) {
            const resp = await fetch(`controllers/EstudianteController.php?action=delete&id=${id}`);
            const res = await resp.json();
            if (res.status === 'success') location.reload();
        }
    });
}
</script>
</body>
</html>