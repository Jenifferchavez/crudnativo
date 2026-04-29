<?php
session_start();
if (!isset($_SESSION['id_user'])) {
  header('Location: ../login.php');
  exit();
}

require_once '../config/Database.php';
$database = new Database();
$db = $database->getConnection();
$estudiantes = $db->query("SELECT e.id_estudiante, e.fecha_nacimiento, e.telefono, e.direccion, e.fecha_ingreso, e.STATUS, u.nombre, u.apellido, u.email, u.username FROM estudiantes e INNER JOIN usuarios u ON e.usuario_id = u.id_user ORDER BY e.id_estudiante DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Estudiantes - Escuela</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" integrity="sha512-t4GWSVZO1eC8BM339Xd7Uphw5s17a86tIZIj8qRxhnKub6WoyhnrxeCIMeAqBPgdZGlCcG2PrZjMc+Wr78+5Xg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    body { background-color: #f8f9fa; }
    .sidebar { min-height: 100vh; background: #212529; color: white; }
    .nav-link { color: #adb5bd; }
    .nav-link:hover, .nav-link.active { color: white; background: #343a40; }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3">
        <h4 class="text-center mb-4"><i class="fas fa-school me-2"></i>Escuela</h4>
        <hr>
        <ul class="nav flex-column">
          <li class="nav-item"><a class="nav-link" href="../index.php"><i class="fas fa-home me-2"></i>Dashboard</a></li>
          <li class="nav-item"><a class="nav-link active" href="../views/Estudiantes.php"><i class="fas fa-user-graduate me-2"></i> Estudiantes</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Profesores.php"><i class="fas fa-chalkboard-teacher me-2"></i> Profesores</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Materias.php"><i class="fas fa-book me-2"></i> Materias</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Cursos.php"><i class="fas fa-chalkboard-user me-2"></i> Cursos</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Horarios.php"><i class="fas fa-user-clock me-2"></i> Horarios</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Matriculas.php"><i class="fas fa-file-signature me-2"></i> Matrículas</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Calificaciones.php"><i class="fas fa-star me-2"></i> Calificaciones</a></li>
        </ul>
        <hr>
        <a href="../controllers/AuthController.php?action=logout" class="btn btn-danger w-100 mt-4"><i class="fas fa-sign-out-alt me-2"></i>Salir</a>
      </nav>
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Estudiantes</h1>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#estudianteModal" onclick="openEstudianteForm()"><i class="fas fa-plus me-2"></i>Nuevo Estudiante</button>
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr><th>#</th><th>Nombre</th><th>Email</th><th>Teléfono</th><th>Ingreso</th><th>Estado</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($estudiantes as $alumno): ?>
                    <tr>
                      <td><?= htmlspecialchars($alumno['id_estudiante']) ?></td>
                      <td><?= htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellido']) ?></td>
                      <td><?= htmlspecialchars($alumno['email']) ?></td>
                      <td><?= htmlspecialchars($alumno['telefono']) ?></td>
                      <td><?= htmlspecialchars($alumno['fecha_ingreso']) ?></td>
                      <td><?= $alumno['STATUS'] ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>' ?></td>
                      <td>
                        <button class="btn btn-sm btn-info" onclick="editEstudiante(<?= $alumno['id_estudiante'] ?>, <?= json_encode($alumno['nombre']) ?>, <?= json_encode($alumno['apellido']) ?>, <?= json_encode($alumno['email']) ?>, <?= json_encode($alumno['username']) ?>, <?= json_encode($alumno['telefono']) ?>, <?= json_encode($alumno['direccion']) ?>, <?= json_encode($alumno['fecha_nacimiento']) ?>, <?= json_encode($alumno['fecha_ingreso']) ?>, <?= $alumno['STATUS'] ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteEstudiante(<?= $alumno['id_estudiante'] ?>)"><i class="fas fa-trash"></i></button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <div class="modal fade" id="estudianteModal" tabindex="-1" aria-labelledby="estudianteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="estudianteModalLabel">Nuevo Estudiante</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <form id="estudianteForm">
          <div class="modal-body">
            <input type="hidden" name="id_estudiante" id="id_estudiante">
            <div class="row gy-3">
              <div class="col-md-6">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" id="nombre" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Apellido</label>
                <input type="text" class="form-control" name="apellido" id="apellido" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" id="email" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Usuario</label>
                <input type="text" class="form-control" name="username" id="username" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Contraseña</label>
                <input type="password" class="form-control" name="password" id="password">
                <div class="form-text">Solo completa la contraseña al crear o si deseas actualizarla.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Fecha de nacimiento</label>
                <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="telefono" id="telefono">
              </div>
              <div class="col-md-6">
                <label class="form-label">Dirección</label>
                <input type="text" class="form-control" name="direccion" id="direccion">
              </div>
              <div class="col-md-6">
                <label class="form-label">Fecha de ingreso</label>
                <input type="date" class="form-control" name="fecha_ingreso" id="fecha_ingreso" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Estado</label>
                <select class="form-select" name="STATUS" id="STATUS">
                  <option value="1">Activo</option>
                  <option value="0">Inactivo</option>
                </select>
              </div>
              <input type="hidden" name="rol" value="estudiante">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js" integrity="sha512-3dZ9wIrMMij8rOH7X3kLfXAzwtcHpuYpEgQg1OA4QAob1e81H8ntUQmQm3pBudqIoySO5j0tHN4ENzA6+n2r4w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    const estudianteModal = new bootstrap.Modal(document.getElementById('estudianteModal'));

    function openEstudianteForm() {
      document.getElementById('estudianteModalLabel').textContent = 'Nuevo Estudiante';
      document.getElementById('estudianteForm').reset();
      document.getElementById('id_estudiante').value = '';
      estudianteModal.show();
    }

    function editEstudiante(id, nombre, apellido, email, username, telefono, direccion, fechaNacimiento, fechaIngreso, status) {
      document.getElementById('estudianteModalLabel').textContent = 'Editar Estudiante';
      document.getElementById('id_estudiante').value = id;
      document.getElementById('nombre').value = nombre;
      document.getElementById('apellido').value = apellido;
      document.getElementById('email').value = email;
      document.getElementById('username').value = username;
      document.getElementById('telefono').value = telefono;
      document.getElementById('direccion').value = direccion;
      document.getElementById('fecha_nacimiento').value = fechaNacimiento;
      document.getElementById('fecha_ingreso').value = fechaIngreso;
      document.getElementById('STATUS').value = status ? '1' : '0';
      estudianteModal.show();
    }

    async function deleteEstudiante(id) {
      const result = await Swal.fire({
        title: 'Eliminar estudiante',
        text: '¿Deseas eliminar este estudiante?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
      });
      if (!result.isConfirmed) return;

      const response = await fetch('../controllers/EstudianteController.php?action=delete&id_estudiante=' + id);
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Eliminado', 'Estudiante eliminado correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', 'No se pudo eliminar.', 'error');
      }
    }

    document.getElementById('estudianteForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const response = await fetch('../controllers/EstudianteController.php?action=save', {
        method: 'POST',
        body: new FormData(e.target)
      });
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Guardado', 'Estudiante guardado correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', data.message || 'No se pudo guardar el estudiante.', 'error');
      }
    });
  </script>
</body>
</html>
