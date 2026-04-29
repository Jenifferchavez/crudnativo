<?php
session_start();
if (!isset($_SESSION['id_user'])) {
  header('Location: ../login.php');
  exit();
}

require_once '../config/Database.php';
$database = new Database();
$db = $database->getConnection();
$matriculas = $db->query("SELECT m.*, e.id_estudiante, u.nombre AS nombre_estudiante, u.apellido AS apellido_estudiante, c.id_curso, mat.nombre AS materia_nombre, u2.nombre AS profesor_nombre, u2.apellido AS profesor_apellido FROM matriculas m INNER JOIN estudiantes e ON m.estudiante_id = e.id_estudiante INNER JOIN usuarios u ON e.usuario_id = u.id_user INNER JOIN cursos c ON m.curso_id = c.id_curso INNER JOIN materias mat ON c.materia_id = mat.id_materia INNER JOIN profesores p ON c.profesor_id = p.id_profesor INNER JOIN usuarios u2 ON p.usuario_id = u2.id_user ORDER BY m.id_matricula DESC")->fetchAll(PDO::FETCH_ASSOC);
$estudiantes = $db->query("SELECT e.id_estudiante, u.nombre, u.apellido FROM estudiantes e INNER JOIN usuarios u ON e.usuario_id = u.id_user WHERE e.STATUS = 1 ORDER BY u.nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
$cursos = $db->query("SELECT c.id_curso, m.nombre AS materia_nombre, u.nombre AS profesor_nombre, u.apellido AS profesor_apellido FROM cursos c INNER JOIN materias m ON c.materia_id = m.id_materia INNER JOIN profesores p ON c.profesor_id = p.id_profesor INNER JOIN usuarios u ON p.usuario_id = u.id_user WHERE c.STATUS = 1 ORDER BY m.nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Matrículas - Escuela</title>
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
          <li class="nav-item"><a class="nav-link" href="../views/Profesores.php"><i class="fas fa-chalkboard-teacher me-2"></i> Profesores</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Materias.php"><i class="fas fa-book me-2"></i> Materias</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Cursos.php"><i class="fas fa-chalkboard-user me-2"></i> Cursos</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Horarios.php"><i class="fas fa-user-clock me-2"></i> Horarios</a></li>
          <li class="nav-item"><a class="nav-link active" href="../views/Matriculas.php"><i class="fas fa-file-signature me-2"></i> Matrículas</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Calificaciones.php"><i class="fas fa-star me-2"></i> Calificaciones</a></li>
        </ul>
        <hr>
        <a href="../controllers/AuthController.php?action=logout" class="btn btn-danger w-100 mt-4"><i class="fas fa-sign-out-alt me-2"></i>Salir</a>
      </nav>
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Matrículas</h1>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#matriculaModal" onclick="openMatriculaForm()"><i class="fas fa-plus me-2"></i>Nueva Matrícula</button>
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr><th>#</th><th>Estudiante</th><th>Curso</th><th>Fecha</th><th>Estado</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($matriculas as $matricula): ?>
                    <tr>
                      <td><?= htmlspecialchars($matricula['id_matricula']) ?></td>
                      <td><?= htmlspecialchars($matricula['nombre_estudiante'] . ' ' . $matricula['apellido_estudiante']) ?></td>
                      <td><?= htmlspecialchars($matricula['materia_nombre'] . ' / ' . $matricula['profesor_nombre'] . ' ' . $matricula['profesor_apellido']) ?></td>
                      <td><?= htmlspecialchars($matricula['fecha']) ?></td>
                      <td><?= $matricula['STATUS'] ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>' ?></td>
                      <td>
                        <button class="btn btn-sm btn-info" onclick="editMatricula(<?= $matricula['id_matricula'] ?>, <?= $matricula['estudiante_id'] ?>, <?= $matricula['curso_id'] ?>, <?= json_encode($matricula['fecha']) ?>, <?= $matricula['STATUS'] ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteMatricula(<?= $matricula['id_matricula'] ?>)"><i class="fas fa-trash"></i></button>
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

  <div class="modal fade" id="matriculaModal" tabindex="-1" aria-labelledby="matriculaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="matriculaModalLabel">Nueva Matrícula</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <form id="matriculaForm">
          <div class="modal-body">
            <input type="hidden" name="id_matricula" id="id_matricula">
            <div class="row gy-3">
              <div class="col-md-6">
                <label class="form-label">Estudiante</label>
                <select class="form-select" name="estudiante_id" id="estudiante_id" required>
                  <option value="">Seleccione un estudiante</option>
                  <?php foreach ($estudiantes as $estudiante): ?>
                    <option value="<?= $estudiante['id_estudiante'] ?>"><?= htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellido']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Curso</label>
                <select class="form-select" name="curso_id" id="curso_id" required>
                  <option value="">Seleccione un curso</option>
                  <?php foreach ($cursos as $curso): ?>
                    <option value="<?= $curso['id_curso'] ?>"><?= htmlspecialchars($curso['materia_nombre'] . ' / ' . $curso['profesor_nombre'] . ' ' . $curso['profesor_apellido']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Fecha</label>
                <input type="date" class="form-control" name="fecha" id="fecha" value="<?= date('Y-m-d') ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Estado</label>
                <select class="form-select" name="STATUS" id="STATUS">
                  <option value="1">Activo</option>
                  <option value="0">Inactivo</option>
                </select>
              </div>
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
    const matriculaModal = new bootstrap.Modal(document.getElementById('matriculaModal'));

    function openMatriculaForm() {
      document.getElementById('matriculaModalLabel').textContent = 'Nueva Matrícula';
      document.getElementById('matriculaForm').reset();
      document.getElementById('id_matricula').value = '';
      matriculaModal.show();
    }

    function editMatricula(id, estudianteId, cursoId, fecha, status) {
      document.getElementById('matriculaModalLabel').textContent = 'Editar Matrícula';
      document.getElementById('id_matricula').value = id;
      document.getElementById('estudiante_id').value = estudianteId;
      document.getElementById('curso_id').value = cursoId;
      document.getElementById('fecha').value = fecha;
      document.getElementById('STATUS').value = status ? '1' : '0';
      matriculaModal.show();
    }

    async function deleteMatricula(id) {
      const result = await Swal.fire({
        title: 'Eliminar matrícula',
        text: '¿Deseas eliminar esta matrícula?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
      });
      if (!result.isConfirmed) return;
      const response = await fetch('../controllers/MatriculaController.php?action=delete&id_matricula=' + id);
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Eliminado', 'Matrícula eliminada correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', 'No se pudo eliminar.', 'error');
      }
    }

    document.getElementById('matriculaForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const response = await fetch('../controllers/MatriculaController.php?action=save', {
        method: 'POST',
        body: new FormData(e.target)
      });
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Guardado', 'Matrícula guardada correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', 'No se pudo guardar la matrícula.', 'error');
      }
    });
  </script>
</body>
</html>
