<?php
session_start();
if (!isset($_SESSION['id_user'])) {
  header('Location: ../login.php');
  exit();
}

require_once '../config/Database.php';
$database = new Database();
$db = $database->getConnection();
$calificaciones = $db->query("SELECT c.id_calificacion, c.nota_1, c.nota_2, c.nota_3, c.nota_final, c.definitiva, c.observaciones, m.id_matricula, u.nombre AS nombre_estudiante, u.apellido AS apellido_estudiante, mat.nombre AS materia_nombre, u2.nombre AS profesor_nombre, u2.apellido AS profesor_apellido FROM calificaciones c INNER JOIN matriculas m ON c.matricula_id = m.id_matricula INNER JOIN estudiantes e ON m.estudiante_id = e.id_estudiante INNER JOIN usuarios u ON e.usuario_id = u.id_user INNER JOIN cursos cu ON m.curso_id = cu.id_curso INNER JOIN materias mat ON cu.materia_id = mat.id_materia INNER JOIN profesores p ON cu.profesor_id = p.id_profesor INNER JOIN usuarios u2 ON p.usuario_id = u2.id_user ORDER BY c.id_calificacion DESC")->fetchAll(PDO::FETCH_ASSOC);
$matriculas = $db->query("SELECT m.id_matricula, u.nombre AS nombre_estudiante, u.apellido AS apellido_estudiante, mat.nombre AS materia_nombre, u2.nombre AS profesor_nombre, u2.apellido AS profesor_apellido FROM matriculas m INNER JOIN estudiantes e ON m.estudiante_id = e.id_estudiante INNER JOIN usuarios u ON e.usuario_id = u.id_user INNER JOIN cursos cu ON m.curso_id = cu.id_curso INNER JOIN materias mat ON cu.materia_id = mat.id_materia INNER JOIN profesores p ON cu.profesor_id = p.id_profesor INNER JOIN usuarios u2 ON p.usuario_id = u2.id_user WHERE m.STATUS = 1 ORDER BY u.nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calificaciones - Escuela</title>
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
          <li class="nav-item"><a class="nav-link" href="../views/Matriculas.php"><i class="fas fa-file-signature me-2"></i> Matrículas</a></li>
          <li class="nav-item"><a class="nav-link active" href="../views/Calificaciones.php"><i class="fas fa-star me-2"></i> Calificaciones</a></li>
        </ul>
        <hr>
        <a href="../controllers/AuthController.php?action=logout" class="btn btn-danger w-100 mt-4"><i class="fas fa-sign-out-alt me-2"></i>Salir</a>
      </nav>
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Calificaciones</h1>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#calificacionModal" onclick="openCalificacionForm()"><i class="fas fa-plus me-2"></i>Nueva Calificación</button>
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr><th>#</th><th>Estudiante</th><th>Materia</th><th>Profesor</th><th>Nota final</th><th>Definitiva</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($calificaciones as $calificacion): ?>
                    <tr>
                      <td><?= htmlspecialchars($calificacion['id_calificacion']) ?></td>
                      <td><?= htmlspecialchars($calificacion['nombre_estudiante'] . ' ' . $calificacion['apellido_estudiante']) ?></td>
                      <td><?= htmlspecialchars($calificacion['materia_nombre']) ?></td>
                      <td><?= htmlspecialchars($calificacion['profesor_nombre'] . ' ' . $calificacion['profesor_apellido']) ?></td>
                      <td><?= htmlspecialchars($calificacion['nota_final']) ?></td>
                      <td><?= htmlspecialchars($calificacion['definitiva']) ?></td>
                      <td>
                        <button class="btn btn-sm btn-info" onclick="editCalificacion(<?= $calificacion['id_calificacion'] ?>, <?= $calificacion['id_matricula'] ?>, <?= $calificacion['nota_1'] ?? 0 ?>, <?= $calificacion['nota_2'] ?? 0 ?>, <?= $calificacion['nota_3'] ?? 0 ?>, <?= $calificacion['nota_final'] ?? 0 ?>, <?= json_encode($calificacion['observaciones']) ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteCalificacion(<?= $calificacion['id_calificacion'] ?>)"><i class="fas fa-trash"></i></button>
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

  <div class="modal fade" id="calificacionModal" tabindex="-1" aria-labelledby="calificacionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="calificacionModalLabel">Nueva Calificación</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <form id="calificacionForm">
          <div class="modal-body">
            <input type="hidden" name="id_calificacion" id="id_calificacion">
            <div class="row gy-3">
              <div class="col-md-12">
                <label class="form-label">Matrícula</label>
                <select class="form-select" name="matricula_id" id="matricula_id" required>
                  <option value="">Seleccione una matrícula</option>
                  <?php foreach ($matriculas as $matricula): ?>
                    <option value="<?= $matricula['id_matricula'] ?>"><?= htmlspecialchars($matricula['nombre_estudiante'] . ' ' . $matricula['apellido_estudiante'] . ' - ' . $matricula['materia_nombre'] . ' / ' . $matricula['profesor_nombre'] . ' ' . $matricula['profesor_apellido']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Nota 1</label>
                <input type="number" step="0.01" min="0" max="20" class="form-control" name="nota_1" id="nota_1" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Nota 2</label>
                <input type="number" step="0.01" min="0" max="20" class="form-control" name="nota_2" id="nota_2" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Nota 3</label>
                <input type="number" step="0.01" min="0" max="20" class="form-control" name="nota_3" id="nota_3" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Nota final</label>
                <input type="number" step="0.01" min="0" max="20" class="form-control" name="nota_final" id="nota_final" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Observaciones</label>
                <textarea class="form-control" name="observaciones" id="observaciones" rows="3"></textarea>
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
    const calificacionModal = new bootstrap.Modal(document.getElementById('calificacionModal'));

    function openCalificacionForm() {
      document.getElementById('calificacionModalLabel').textContent = 'Nueva Calificación';
      document.getElementById('calificacionForm').reset();
      document.getElementById('id_calificacion').value = '';
      calificacionModal.show();
    }

    function editCalificacion(id, matriculaId, nota1, nota2, nota3, notaFinal, observaciones) {
      document.getElementById('calificacionModalLabel').textContent = 'Editar Calificación';
      document.getElementById('id_calificacion').value = id;
      document.getElementById('matricula_id').value = matriculaId;
      document.getElementById('nota_1').value = nota1;
      document.getElementById('nota_2').value = nota2;
      document.getElementById('nota_3').value = nota3;
      document.getElementById('nota_final').value = notaFinal;
      document.getElementById('observaciones').value = observaciones;
      calificacionModal.show();
    }

    async function deleteCalificacion(id) {
      const result = await Swal.fire({
        title: 'Eliminar calificación',
        text: '¿Deseas eliminar esta calificación?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
      });
      if (!result.isConfirmed) return;
      const response = await fetch('../controllers/CalificacionController.php?action=delete&id_calificacion=' + id);
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Eliminado', 'Calificación eliminada correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', 'No se pudo eliminar.', 'error');
      }
    }

    document.getElementById('calificacionForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const response = await fetch('../controllers/CalificacionController.php?action=save', {
        method: 'POST',
        body: new FormData(e.target)
      });
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Guardado', 'Calificación guardada correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', 'No se pudo guardar la calificación.', 'error');
      }
    });
  </script>
</body>
</html>
