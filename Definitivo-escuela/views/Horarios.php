<?php
session_start();
if (!isset($_SESSION['id_user'])) {
  header('Location: ../login.php');
  exit();
}

require_once '../config/Database.php';
$database = new Database();
$db = $database->getConnection();
$horarios = $db->query("SELECT h.*, c.periodo, m.nombre AS materia_nombre, u.nombre AS profesor_nombre, u.apellido AS profesor_apellido FROM horarios h INNER JOIN cursos c ON h.curso_id = c.id_curso INNER JOIN materias m ON c.materia_id = m.id_materia INNER JOIN profesores p ON c.profesor_id = p.id_profesor INNER JOIN usuarios u ON p.usuario_id = u.id_user ORDER BY h.id_horario DESC")->fetchAll(PDO::FETCH_ASSOC);
$cursos = $db->query("SELECT c.id_curso, m.nombre AS materia_nombre, u.nombre AS profesor_nombre, u.apellido AS profesor_apellido FROM cursos c INNER JOIN materias m ON c.materia_id = m.id_materia INNER JOIN profesores p ON c.profesor_id = p.id_profesor INNER JOIN usuarios u ON p.usuario_id = u.id_user WHERE c.STATUS = 1 ORDER BY m.nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Horarios - Escuela</title>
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
          <li class="nav-item"><a class="nav-link active" href="../views/Horarios.php"><i class="fas fa-user-clock me-2"></i> Horarios</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Matriculas.php"><i class="fas fa-file-signature me-2"></i> Matrículas</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Calificaciones.php"><i class="fas fa-star me-2"></i> Calificaciones</a></li>
        </ul>
        <hr>
        <a href="../controllers/AuthController.php?action=logout" class="btn btn-danger w-100 mt-4"><i class="fas fa-sign-out-alt me-2"></i>Salir</a>
      </nav>
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Horarios</h1>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#horarioModal" onclick="openHorarioForm()"><i class="fas fa-plus me-2"></i>Nuevo Horario</button>
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr><th>#</th><th>Curso</th><th>Día</th><th>Inicio</th><th>Fin</th><th>Salón</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($horarios as $horario): ?>
                    <tr>
                      <td><?= htmlspecialchars($horario['id_horario']) ?></td>
                      <td><?= htmlspecialchars($horario['materia_nombre'] . ' / ' . $horario['profesor_nombre'] . ' ' . $horario['profesor_apellido'] . ' ('. $horario['periodo'] . ')') ?></td>
                      <td><?= htmlspecialchars($horario['dia_semana']) ?></td>
                      <td><?= htmlspecialchars($horario['hora_inicio']) ?></td>
                      <td><?= htmlspecialchars($horario['hora_fin']) ?></td>
                      <td><?= htmlspecialchars($horario['salon']) ?></td>
                      <td>
                        <button class="btn btn-sm btn-info" onclick="editHorario(<?= $horario['id_horario'] ?>, <?= $horario['curso_id'] ?>, <?= json_encode($horario['dia_semana']) ?>, <?= json_encode($horario['hora_inicio']) ?>, <?= json_encode($horario['hora_fin']) ?>, <?= json_encode($horario['salon']) ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteHorario(<?= $horario['id_horario'] ?>)"><i class="fas fa-trash"></i></button>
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

  <div class="modal fade" id="horarioModal" tabindex="-1" aria-labelledby="horarioModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="horarioModalLabel">Nuevo Horario</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <form id="horarioForm">
          <div class="modal-body">
            <input type="hidden" name="id_horario" id="id_horario">
            <div class="row gy-3">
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
                <label class="form-label">Día de la semana</label>
                <select class="form-select" name="dia_semana" id="dia_semana" required>
                  <option value="lunes">Lunes</option>
                  <option value="martes">Martes</option>
                  <option value="miercoles">Miércoles</option>
                  <option value="jueves">Jueves</option>
                  <option value="viernes">Viernes</option>
                  <option value="sabado">Sábado</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Hora inicio</label>
                <input type="time" class="form-control" name="hora_inicio" id="hora_inicio" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Hora fin</label>
                <input type="time" class="form-control" name="hora_fin" id="hora_fin" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Salón</label>
                <input type="text" class="form-control" name="salon" id="salon" required>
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
    const horarioModal = new bootstrap.Modal(document.getElementById('horarioModal'));

    function openHorarioForm() {
      document.getElementById('horarioModalLabel').textContent = 'Nuevo Horario';
      document.getElementById('horarioForm').reset();
      document.getElementById('id_horario').value = '';
      horarioModal.show();
    }

    function editHorario(id, cursoId, dia, inicio, fin, salon) {
      document.getElementById('horarioModalLabel').textContent = 'Editar Horario';
      document.getElementById('id_horario').value = id;
      document.getElementById('curso_id').value = cursoId;
      document.getElementById('dia_semana').value = dia;
      document.getElementById('hora_inicio').value = inicio;
      document.getElementById('hora_fin').value = fin;
      document.getElementById('salon').value = salon;
      horarioModal.show();
    }

    async function deleteHorario(id) {
      const result = await Swal.fire({
        title: 'Eliminar horario',
        text: '¿Deseas eliminar este horario?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
      });
      if (!result.isConfirmed) return;

      const response = await fetch('../controllers/HorarioController.php?action=delete&id_horario=' + id);
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Eliminado', 'Horario eliminado correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', 'No se pudo eliminar.', 'error');
      }
    }

    document.getElementById('horarioForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const response = await fetch('../controllers/HorarioController.php?action=save', {
        method: 'POST',
        body: new FormData(e.target)
      });
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Guardado', 'Horario guardado correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', 'No se pudo guardar el horario.', 'error');
      }
    });
  </script>
</body>
</html>
