<?php
session_start();
if (!isset($_SESSION['id_user'])) {
  header('Location: ../login.php');
  exit();
}

require_once '../config/Database.php';
$database = new Database();
$db = $database->getConnection();
$cursos = $db->query("SELECT c.*, m.nombre AS materia_nombre, u.nombre AS profesor_nombre, u.apellido AS profesor_apellido FROM cursos c INNER JOIN materias m ON c.materia_id = m.id_materia INNER JOIN profesores p ON c.profesor_id = p.id_profesor INNER JOIN usuarios u ON p.usuario_id = u.id_user ORDER BY c.id_curso DESC")->fetchAll(PDO::FETCH_ASSOC);
$materias = $db->query("SELECT id_materia, nombre FROM materias WHERE STATUS = 1 ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
$profesores = $db->query("SELECT p.id_profesor, u.nombre, u.apellido FROM profesores p INNER JOIN usuarios u ON p.usuario_id = u.id_user WHERE p.STATUS = 1 ORDER BY u.nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cursos - Escuela</title>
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
          <li class="nav-item"><a class="nav-link active" href="../views/Cursos.php"><i class="fas fa-chalkboard-user me-2"></i> Cursos</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Horarios.php"><i class="fas fa-user-clock me-2"></i> Horarios</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Matriculas.php"><i class="fas fa-file-signature me-2"></i> Matrículas</a></li>
          <li class="nav-item"><a class="nav-link" href="../views/Calificaciones.php"><i class="fas fa-star me-2"></i> Calificaciones</a></li>
        </ul>
        <hr>
        <a href="../controllers/AuthController.php?action=logout" class="btn btn-danger w-100 mt-4"><i class="fas fa-sign-out-alt me-2"></i>Salir</a>
      </nav>
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Cursos</h1>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cursoModal" onclick="openCursoForm()"><i class="fas fa-plus me-2"></i>Nuevo Curso</button>
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr><th>#</th><th>Materia</th><th>Profesor</th><th>Periodo</th><th>Año</th><th>Cupo</th><th>Estado</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($cursos as $curso): ?>
                    <tr>
                      <td><?= htmlspecialchars($curso['id_curso']) ?></td>
                      <td><?= htmlspecialchars($curso['materia_nombre']) ?></td>
                      <td><?= htmlspecialchars($curso['profesor_nombre'] . ' ' . $curso['profesor_apellido']) ?></td>
                      <td><?= htmlspecialchars($curso['periodo']) ?></td>
                      <td><?= htmlspecialchars($curso['anio']) ?></td>
                      <td><?= htmlspecialchars($curso['cupo_max']) ?></td>
                      <td><?= $curso['STATUS'] ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>' ?></td>
                      <td>
                        <button class="btn btn-sm btn-info" onclick="editCurso(<?= $curso['id_curso'] ?>, <?= $curso['materia_id'] ?>, <?= $curso['profesor_id'] ?>, <?= json_encode($curso['periodo']) ?>, <?= $curso['anio'] ?>, <?= $curso['cupo_max'] ?>, <?= $curso['STATUS'] ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="deleteCurso(<?= $curso['id_curso'] ?>)"><i class="fas fa-trash"></i></button>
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

  <div class="modal fade" id="cursoModal" tabindex="-1" aria-labelledby="cursoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="cursoModalLabel">Nuevo Curso</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <form id="cursoForm">
          <div class="modal-body">
            <input type="hidden" name="id_curso" id="id_curso">
            <div class="row gy-3">
              <div class="col-md-6">
                <label class="form-label">Materia</label>
                <select class="form-select" name="materia_id" id="materia_id" required>
                  <option value="">Seleccione una materia</option>
                  <?php foreach ($materias as $materia): ?>
                    <option value="<?= $materia['id_materia'] ?>"><?= htmlspecialchars($materia['nombre']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Profesor</label>
                <select class="form-select" name="profesor_id" id="profesor_id" required>
                  <option value="">Seleccione un profesor</option>
                  <?php foreach ($profesores as $profesor): ?>
                    <option value="<?= $profesor['id_profesor'] ?>"><?= htmlspecialchars($profesor['nombre'] . ' ' . $profesor['apellido']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Periodo</label>
                <input type="text" class="form-control" name="periodo" id="periodo" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Año</label>
                <input type="number" min="2020" max="2100" class="form-control" name="anio" id="anio" value="<?= date('Y') ?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Cupo máximo</label>
                <input type="number" min="1" class="form-control" name="cupo_max" id="cupo_max" required>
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
    const cursoModal = new bootstrap.Modal(document.getElementById('cursoModal'));

    function openCursoForm() {
      document.getElementById('cursoModalLabel').textContent = 'Nuevo Curso';
      document.getElementById('cursoForm').reset();
      document.getElementById('id_curso').value = '';
      cursoModal.show();
    }

    function editCurso(id, materiaId, profesorId, periodo, anio, cupoMax, status) {
      document.getElementById('cursoModalLabel').textContent = 'Editar Curso';
      document.getElementById('id_curso').value = id;
      document.getElementById('materia_id').value = materiaId;
      document.getElementById('profesor_id').value = profesorId;
      document.getElementById('periodo').value = periodo;
      document.getElementById('anio').value = anio;
      document.getElementById('cupo_max').value = cupoMax;
      document.getElementById('STATUS').value = status ? '1' : '0';
      cursoModal.show();
    }

    async function deleteCurso(id) {
      const result = await Swal.fire({
        title: 'Eliminar curso',
        text: '¿Deseas eliminar este curso?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
      });
      if (!result.isConfirmed) return;

      const response = await fetch('../controllers/CursoController.php?action=delete&id_curso=' + id);
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Eliminado', 'Curso eliminado correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', 'No se pudo eliminar.', 'error');
      }
    }

    document.getElementById('cursoForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const response = await fetch('../controllers/CursoController.php?action=save', {
        method: 'POST',
        body: new FormData(e.target)
      });
      const data = await response.json();
      if (data.status === 'success') {
        Swal.fire('Guardado', 'Curso guardado correctamente.', 'success').then(() => location.reload());
      } else {
        Swal.fire('Error', 'No se pudo guardar el curso.', 'error');
      }
    });
  </script>
</body>
</html>
