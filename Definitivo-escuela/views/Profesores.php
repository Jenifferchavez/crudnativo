<?php
session_start();
if (!isset($_SESSION['id_user'])) {
  header('Location: ../login.php');
  exit();
}

require_once '../config/Database.php';
$database = new Database();
$db = $database->getConnection();
$profesores = $db->query("SELECT p.id_profesor, p.asignatura, p.telefono, p.STATUS, u.nombre, u.apellido, u.email, u.username FROM profesores p INNER JOIN usuarios u ON p.usuario_id = u.id_user ORDER BY p.id_profesor DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profesores - Escuela</title>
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
          <li class="nav-item"><a class="nav-link" href="../views/Estudiantes.php"><i class="fas fa-user-graduate me-2"></i> Estudiantes</a></li>
          <li class="nav-item"><a class="nav-link active" href="../views/Profesores.php"><i class="fas fa-chalkboard-teacher me-2"></i> Profesores</a></li>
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
          <h1 class="h2">Profesores</h1>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#profesorModal" onclick="openProfesorForm()"><i class="fas fa-plus me-2"></i>Nuevo Profesor</button>
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr><th>#</th><th>Nombre</th><th>Email</th><th>Asignatura</th><th>Teléfono</th><th>Estado</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($profesores as $profesor): ?>
                    <tr>
                      <td><?= htmlspecialchars($profesor['id_profesor']) ?></td>
                      <td><?= htmlspecialchars($profesor['nombre'] . ' ' . $profesor['apellido']) ?></td>
                      <td><?= htmlspecialchars($profesor['email']) ?></td>
                      <td><?= htmlspecialchars($profesor['asignatura']) ?></td>
                      <td><?= htmlspecialchars($profesor['telefono']) ?></td>
                      <td><?= $profesor['STATUS'] ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>' ?></td>
                      <td>
                        <button class="btn btn-sm btn-info" onclick="editProfesor(<?= $profesor['id_profesor'] ?>, <?= json_encode($profesor['nombre']) ?>, <?= json_encode($profesor['apellido']) ?>, <?= json_encode($profesor['email']) ?>, <?= json_encode($profesor['username']) ?>, <?= json_encode($profesor['asignatura']) ?>, <?= json_encode($profesor['telefono']) ?>, <?= $profesor['STATUS'] ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteProfesor(<?= $profesor['id_profesor'] ?>)"><i class="fas fa-trash"></i></button>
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

  <div class="modal fade" id="profesorModal" tabindex="-1" aria-labelledby="profesorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="profesorModalLabel">Nuevo Profesor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <form id="profesorForm">
          <div class="modal-body">
            <input type="hidden" name="id_profesor" id="id_profesor">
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
              </div>
              <div class="col-md-6">
                <label class="form-label">Asignatura</label>
                <input type="text" class="form-control" name="asignatura" id="asignatura">
              </div>
              <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="telefono" id="telefono">
              </div>
              <div class="col-md-6">
                <label class="form-label">Estado</label>
                <select class="form-select" name="STATUS" id="STATUS">
                  <option value="1">Activo</option>
                  <option value="0">Inactivo</option>
                </select>
              </div>
              <input type="hidden" name="rol" value="profesor">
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
    const profesorModal = new bootstrap.Modal(document.getElementById('profesorModal'));

    function openProfesorForm() {
      document.getElementById('profesorModalLabel').textContent = 'Nuevo Profesor';
      document.getElementById('profesorForm').reset();
      document.getElementById('id_profesor').value = '';
      profesorModal.show();
    }

    function editProfesor(id, nombre, apellido, email, username, asignatura, telefono, status) {
      document.getElementById('profesorModalLabel').textContent = 'Editar Profesor';
      document.getElementById('id_profesor').value = id;
      document.getElementById('nombre').value = nombre;
      document.getElementById('apellido').value = apellido;
      document.getElementById('email').value = email;
      document.getElementById('username').value = username;
      document.getElementById('asignatura').value = asignatura;
      document.getElementById('telefono').value = telefono;
      document.getElementById('STATUS').value = status ? '1' : '0';
      profesorModal.show();
    }

    async function deleteProfesor(id) {
      const result = await Swal.fire({
        title: 'Eliminar profesor',
        text: '¿Deseas eliminar este profesor?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
      });
      if (!result.isConfirmed) return;

      const response = await fetch('../controllers/ProfesorController.php?action=delete&id_profesor=' + id);
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Eliminado', 'Profesor eliminado correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', 'No se pudo eliminar.', 'error');
      }
    }

    document.getElementById('profesorForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const response = await fetch('../controllers/ProfesorController.php?action=save', {
        method: 'POST',
        body: new FormData(e.target)
      });
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Guardado', 'Profesor guardado correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', data.message || 'No se pudo guardar el profesor.', 'error');
      }
    });
  </script>
</body>
</html>
