<?php
/**
 * index.php — Panel de control principal del Sistema de Gestión Escolar
 * Incluye vistas de: Estudiantes, Profesores, Matrículas, Calificaciones
 */

session_start();

// SEGURIDAD: si no hay sesión activa, redirigir al login
if (!isset($_SESSION['id_user'])) {
  header("Location: login.php");
  exit();
}

require_once 'config/Database.php';
require_once 'models/Estudiante.php';
require_once 'models/Profesor.php';
require_once 'models/Matricula.php';
require_once 'models/Calificacion.php';

// INICIAMOS LA BASE DE DATOS Y CARGAMOS TODOS LOS MODELOS
$db           = (new Database())->getConnection();
$estudiante   = new Estudiante($db);
$profesor     = new Profesor($db);
$matricula    = new Matricula($db);
$calificacion = new Calificacion($db);

// EJECUTAMOS LOS READ DE CADA MODELO PARA LLENAR LAS TABLAS
$stmtEstudiantes   = $estudiante->read();
$stmtProfesores    = $profesor->read();
$stmtMatriculas    = $matricula->read();
$stmtCalificaciones = $calificacion->read();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — Sistema Escolar</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" crossorigin="anonymous"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous"/>
  <style>
    body { background-color: #f8f9fa; }
    .sidebar { min-width: 240px; height: 100vh; background: #212529; color: white; position: sticky; top: 0; overflow-y: auto; }
    .nav-link { color: #adb5bd; padding: 13px 20px; transition: 0.2s; cursor: pointer; }
    .nav-link:hover { color: white; background: #343a40; }
    .nav-link.active { color: white; background: #0d6efd; }
    .section { display: none; }
    .section.active { display: block; }
    .badge-status-1  { background-color: #198754; }
    .badge-status-0  { background-color: #6c757d; }
  </style>
</head>
<body class="d-flex">

<!-- ===================== SIDEBAR ===================== -->
<div class="sidebar shadow">
  <div class="p-4 text-center border-bottom border-secondary">
    <i class="fas fa-graduation-cap fa-2x text-primary mb-2"></i>
    <h6 class="fw-bold m-0 text-white">SISTEMA ESCOLAR</h6>
    <small class="text-secondary"><?= htmlspecialchars($_SESSION['nombre']) ?></small>
  </div>
  <nav class="nav flex-column mt-2">
    <a class="nav-link active" onclick="showSection('estudiantes')">
      <i class="fas fa-user-graduate me-2"></i>Estudiantes
    </a>
    <a class="nav-link" onclick="showSection('profesores')">
      <i class="fas fa-chalkboard-teacher me-2"></i>Profesores
    </a>
    <a class="nav-link" onclick="showSection('matriculas')">
      <i class="fas fa-clipboard-list me-2"></i>Matrículas
    </a>
    <a class="nav-link" onclick="showSection('calificaciones')">
      <i class="fas fa-star-half-alt me-2"></i>Calificaciones
    </a>
    <hr class="border-secondary mx-3">
    <a href="controllers/AuthController.php?action=logout" class="nav-link text-danger">
      <i class="fas fa-sign-out-alt me-2"></i>Cerrar sesión
    </a>
  </nav>
</div>

<!-- ===================== CONTENIDO PRINCIPAL ===================== -->
<div class="container-fluid p-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Bienvenido, <span class="text-primary"><?= htmlspecialchars($_SESSION['nombre']) ?></span></h5>
  </div>

  <!-- =================== SECCIÓN ESTUDIANTES =================== -->
  <div id="section-estudiantes" class="section active">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5><i class="fas fa-user-graduate me-2 text-primary"></i>Estudiantes</h5>
      <button class="btn btn-primary shadow-sm" onclick="openModal('estudiante')">
        <i class="fas fa-plus me-2"></i>Nuevo Estudiante
      </button>
    </div>
    <div class="card shadow-sm border-0">
      <div class="card-body p-0">
        <table class="table table-hover m-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3">ID</th>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>Email</th>
              <th>Teléfono</th>
              <th>Fecha Ingreso</th>
              <th>Estado</th>
              <th class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $stmtEstudiantes->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
              <td class="ps-3 fw-medium"><?= $row['id_estudiante'] ?></td>
              <td><?= htmlspecialchars($row['nombre']) ?></td>
              <td><?= htmlspecialchars($row['apellido']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['telefono'] ?? '—') ?></td>
              <td><?= $row['fecha_ingreso'] ?></td>
              <td>
                <span class="badge rounded-pill badge-status-<?= $row['STATUS'] ?>">
                  <?= $row['STATUS'] ? 'Activo' : 'Inactivo' ?>
                </span>
              </td>
              <td class="text-center">
                <button onclick="openModalEdit('estudiante', <?= $row['id_estudiante'] ?>)"
                  class="btn btn-sm btn-info text-dark shadow-sm">
                  <i class="fas fa-edit"></i>
                </button>
                <button onclick="toggleStatus('estudiante', <?= $row['id_estudiante'] ?>)"
                  class="btn btn-sm btn-warning shadow-sm">
                  <i class="fas fa-toggle-on"></i>
                </button>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- =================== SECCIÓN PROFESORES =================== -->
  <div id="section-profesores" class="section">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5><i class="fas fa-chalkboard-teacher me-2 text-primary"></i>Profesores</h5>
      <button class="btn btn-primary shadow-sm" onclick="openModal('profesor')">
        <i class="fas fa-plus me-2"></i>Nuevo Profesor
      </button>
    </div>
    <div class="card shadow-sm border-0">
      <div class="card-body p-0">
        <table class="table table-hover m-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3">ID</th>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>Email</th>
              <th>Asignatura</th>
              <th>Teléfono</th>
              <th>Estado</th>
              <th class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $stmtProfesores->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
              <td class="ps-3 fw-medium"><?= $row['id_profesor'] ?></td>
              <td><?= htmlspecialchars($row['nombre']) ?></td>
              <td><?= htmlspecialchars($row['apellido']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['asignatura'] ?? '—') ?></td>
              <td><?= htmlspecialchars($row['telefono'] ?? '—') ?></td>
              <td>
                <span class="badge rounded-pill badge-status-<?= $row['STATUS'] ?>">
                  <?= $row['STATUS'] ? 'Activo' : 'Inactivo' ?>
                </span>
              </td>
              <td class="text-center">
                <button onclick="openModalEdit('profesor', <?= $row['id_profesor'] ?>)"
                  class="btn btn-sm btn-info text-dark shadow-sm">
                  <i class="fas fa-edit"></i>
                </button>
                <button onclick="toggleStatus('profesor', <?= $row['id_profesor'] ?>)"
                  class="btn btn-sm btn-warning shadow-sm">
                  <i class="fas fa-toggle-on"></i>
                </button>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- =================== SECCIÓN MATRÍCULAS =================== -->
  <div id="section-matriculas" class="section">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5><i class="fas fa-clipboard-list me-2 text-primary"></i>Matrículas</h5>
      <button class="btn btn-primary shadow-sm" onclick="openModal('matricula')">
        <i class="fas fa-plus me-2"></i>Nueva Matrícula
      </button>
    </div>
    <div class="card shadow-sm border-0">
      <div class="card-body p-0">
        <table class="table table-hover m-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3">ID</th>
              <th>Estudiante</th>
              <th>Curso</th>
              <th>Fecha</th>
              <th>Estado</th>
              <th class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $stmtMatriculas->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
              <td class="ps-3 fw-medium"><?= $row['id_matricula'] ?></td>
              <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></td>
              <td><?= htmlspecialchars($row['nombre_curso'] ?? '—') ?></td>
              <td><?= $row['fecha'] ?></td>
              <td>
                <span class="badge rounded-pill badge-status-<?= $row['STATUS'] ?>">
                  <?= $row['STATUS'] ? 'Activa' : 'Inactiva' ?>
                </span>
              </td>
              <td class="text-center">
                <button onclick="openModalEdit('matricula', <?= $row['id_matricula'] ?>)"
                  class="btn btn-sm btn-info text-dark shadow-sm">
                  <i class="fas fa-edit"></i>
                </button>
                <button onclick="toggleStatus('matricula', <?= $row['id_matricula'] ?>)"
                  class="btn btn-sm btn-warning shadow-sm">
                  <i class="fas fa-toggle-on"></i>
                </button>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- =================== SECCIÓN CALIFICACIONES =================== -->
  <div id="section-calificaciones" class="section">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5><i class="fas fa-star-half-alt me-2 text-primary"></i>Calificaciones</h5>
      <button class="btn btn-primary shadow-sm" onclick="openModal('calificacion')">
        <i class="fas fa-plus me-2"></i>Nueva Calificación
      </button>
    </div>
    <div class="card shadow-sm border-0">
      <div class="card-body p-0">
        <table class="table table-hover m-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3">ID</th>
              <th>Estudiante</th>
              <th>Curso</th>
              <th>Nota 1</th>
              <th>Nota 2</th>
              <th>Nota 3</th>
              <th>Final</th>
              <th>Definitiva</th>
              <th>Resultado</th>
              <th class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $stmtCalificaciones->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
              <td class="ps-3 fw-medium"><?= $row['id_calificacion'] ?></td>
              <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></td>
              <td><?= htmlspecialchars($row['nombre_curso'] ?? '—') ?></td>
              <td><?= $row['nota_1'] ?? '—' ?></td>
              <td><?= $row['nota_2'] ?? '—' ?></td>
              <td><?= $row['nota_3'] ?? '—' ?></td>
              <td><?= $row['nota_final'] ?? '—' ?></td>
              <td><strong><?= $row['definitiva'] ?? '—' ?></strong></td>
              <td>
                <?php if (!is_null($row['definitiva'])): ?>
                  <span class="badge rounded-pill <?= $row['definitiva'] >= 3 ? 'bg-success' : 'bg-danger' ?>">
                    <?= $row['definitiva'] >= 3 ? 'Aprobado' : 'Reprobado' ?>
                  </span>
                <?php else: ?>
                  <span class="badge bg-secondary rounded-pill">Sin notas</span>
                <?php endif; ?>
              </td>
              <td class="text-center">
                <button onclick="openModalEdit('calificacion', <?= $row['id_calificacion'] ?>)"
                  class="btn btn-sm btn-info text-dark shadow-sm">
                  <i class="fas fa-edit"></i>
                </button>
                <button onclick="deleteRecord('calificacion', <?= $row['id_calificacion'] ?>)"
                  class="btn btn-sm btn-danger shadow-sm">
                  <i class="fas fa-trash"></i>
                </button>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div><!-- fin container -->

<!-- ===================== MODAL ESTUDIANTE ===================== -->
<div class="modal fade" id="modalEstudiante" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="formEstudiante">
        <div class="modal-header">
          <h5 class="modal-title" id="titleEstudiante">Nuevo Estudiante</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_estudiante" id="estId">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold">Nombre</label>
              <input type="text" name="nombre" id="estNombre" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Apellido</label>
              <input type="text" name="apellido" id="estApellido" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Email</label>
              <input type="email" name="email" id="estEmail" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Username</label>
              <input type="text" name="username" id="estUsername" class="form-control" required>
            </div>
            <div class="col-md-6" id="estPasswordGroup">
              <label class="form-label small fw-bold">Contraseña</label>
              <input type="password" name="password" id="estPassword" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Teléfono</label>
              <input type="text" name="telefono" id="estTelefono" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Fecha de Nacimiento</label>
              <input type="date" name="fecha_nacimiento" id="estFechaNac" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Fecha de Ingreso</label>
              <input type="date" name="fecha_ingreso" id="estFechaIng" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Dirección</label>
              <input type="text" name="direccion" id="estDireccion" class="form-control">
            </div>
            <div class="col-12">
              <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" name="status" id="estStatus" value="1" checked>
                <label class="form-check-label">Estudiante Activo</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ===================== MODAL PROFESOR ===================== -->
<div class="modal fade" id="modalProfesor" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formProfesor">
        <div class="modal-header">
          <h5 class="modal-title" id="titleProfesor">Nuevo Profesor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_profesor" id="profId">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold">Nombre</label>
              <input type="text" name="nombre" id="profNombre" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Apellido</label>
              <input type="text" name="apellido" id="profApellido" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Email</label>
              <input type="email" name="email" id="profEmail" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Username</label>
              <input type="text" name="username" id="profUsername" class="form-control" required>
            </div>
            <div class="col-md-6" id="profPasswordGroup">
              <label class="form-label small fw-bold">Contraseña</label>
              <input type="password" name="password" id="profPassword" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Asignatura</label>
              <input type="text" name="asignatura" id="profAsignatura" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Teléfono</label>
              <input type="text" name="telefono" id="profTelefono" class="form-control">
            </div>
            <div class="col-12">
              <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" name="status" id="profStatus" value="1" checked>
                <label class="form-check-label">Profesor Activo</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ===================== MODAL MATRÍCULA ===================== -->
<div class="modal fade" id="modalMatricula" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formMatricula">
        <div class="modal-header">
          <h5 class="modal-title" id="titleMatricula">Nueva Matrícula</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_matricula" id="matId">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold">ID Estudiante</label>
              <input type="number" name="estudiante_id" id="matEstudiante" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">ID Curso</label>
              <input type="number" name="curso_id" id="matCurso" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Fecha</label>
              <input type="date" name="fecha" id="matFecha" class="form-control" required>
            </div>
            <div class="col-12">
              <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" name="STATUS" id="matStatus" value="1" checked>
                <label class="form-check-label">Matrícula Activa</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ===================== MODAL CALIFICACIÓN ===================== -->
<div class="modal fade" id="modalCalificacion" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formCalificacion">
        <div class="modal-header">
          <h5 class="modal-title" id="titleCalificacion">Nueva Calificación</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_calificacion" id="calId">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label small fw-bold">ID Matrícula</label>
              <input type="number" name="matricula_id" id="calMatricula" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Nota 1</label>
              <input type="number" step="0.01" min="0" max="5" name="nota_1" id="calNota1" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Nota 2</label>
              <input type="number" step="0.01" min="0" max="5" name="nota_2" id="calNota2" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Nota 3</label>
              <input type="number" step="0.01" min="0" max="5" name="nota_3" id="calNota3" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Nota Final</label>
              <input type="number" step="0.01" min="0" max="5" name="nota_final" id="calNotaFinal" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Observaciones</label>
              <textarea name="observaciones" id="calObs" class="form-control" rows="2"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ===================== SCRIPTS ===================== -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

// -------------------------------------------------------
// NAVEGACIÓN: mostrar/ocultar secciones por el sidebar
// -------------------------------------------------------
function showSection(name) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
  document.getElementById('section-' + name).classList.add('active');
  event.currentTarget.classList.add('active');
}

// -------------------------------------------------------
// MODALES: instancias de Bootstrap para cada entidad
// -------------------------------------------------------
const modals = {};
document.addEventListener('DOMContentLoaded', () => {
  ['Estudiante','Profesor','Matricula','Calificacion'].forEach(name => {
    modals[name.toLowerCase()] = new bootstrap.Modal(document.getElementById('modal' + name));
  });
  bindForm('formEstudiante',   'EstudianteController', 'estId',  'modalEstudiante',   'titleEstudiante');
  bindForm('formProfesor',     'ProfesorController',   'profId', 'modalProfesor',      'titleProfesor');
  bindForm('formMatricula',    'MatriculaController',  'matId',  'modalMatricula',     'titleMatricula');
  bindForm('formCalificacion', 'CalificacionController','calId', 'modalCalificacion',  'titleCalificacion');
});

// -------------------------------------------------------
// ABRIR MODAL VACÍO (nuevo registro)
// -------------------------------------------------------
function openModal(entity) {
  const formId = 'form' + entity.charAt(0).toUpperCase() + entity.slice(1);
  document.getElementById(formId).reset();

  const idFields = {
    estudiante:   'estId',
    profesor:     'profId',
    matricula:    'matId',
    calificacion: 'calId'
  };
  document.getElementById(idFields[entity]).value = '';

  const titles = {
    estudiante:   'titleEstudiante',
    profesor:     'titleProfesor',
    matricula:    'titleMatricula',
    calificacion: 'titleCalificacion'
  };
  const labels = {
    estudiante:   'Nuevo Estudiante',
    profesor:     'Nuevo Profesor',
    matricula:    'Nueva Matrícula',
    calificacion: 'Nueva Calificación'
  };
  document.getElementById(titles[entity]).innerText = labels[entity];

  // Mostrar campo password en creación
  if (entity === 'estudiante') document.getElementById('estPasswordGroup').style.display = 'block';
  if (entity === 'profesor')   document.getElementById('profPasswordGroup').style.display = 'block';

  modals[entity].show();
}

// -------------------------------------------------------
// ABRIR MODAL CON DATOS (editar registro)
// Obtiene los datos desde el controller con fetch
// -------------------------------------------------------
async function openModalEdit(entity, id) {
  const controllers = {
    estudiante:   'EstudianteController',
    profesor:     'ProfesorController',
    matricula:    'MatriculaController',
    calificacion: 'CalificacionController'
  };
  const idParams = {
    estudiante:   'id_estudiante',
    profesor:     'id_profesor',
    matricula:    'id_matricula',
    calificacion: 'id_calificacion'
  };

  // Ocultar campo password en edición (no se cambia desde aquí)
  if (entity === 'estudiante') document.getElementById('estPasswordGroup').style.display = 'none';
  if (entity === 'profesor')   document.getElementById('profPasswordGroup').style.display = 'none';

  const resp = await fetch(`controllers/${controllers[entity]}.php?action=getOne&${idParams[entity]}=${id}`);
  const res  = await resp.json();

  if (res.status !== 'success') {
    Swal.fire('Error', 'No se pudo cargar el registro', 'error');
    return;
  }

  const d = res.data;
  const titleIds = { estudiante:'titleEstudiante', profesor:'titleProfesor', matricula:'titleMatricula', calificacion:'titleCalificacion' };
  const editLabels = { estudiante:'Editar Estudiante', profesor:'Editar Profesor', matricula:'Editar Matrícula', calificacion:'Editar Calificación' };
  document.getElementById(titleIds[entity]).innerText = editLabels[entity];

  // Llenar campos según entidad
  if (entity === 'estudiante') {
    document.getElementById('estId').value        = d.id_estudiante;
    document.getElementById('estNombre').value    = d.nombre;
    document.getElementById('estApellido').value  = d.apellido;
    document.getElementById('estEmail').value     = d.email;
    document.getElementById('estUsername').value  = d.username || '';
    document.getElementById('estTelefono').value  = d.telefono || '';
    document.getElementById('estFechaNac').value  = d.fecha_nacimiento || '';
    document.getElementById('estFechaIng').value  = d.fecha_ingreso || '';
    document.getElementById('estDireccion').value = d.direccion || '';
    document.getElementById('estStatus').checked  = d.STATUS == 1;
  }
  if (entity === 'profesor') {
    document.getElementById('profId').value          = d.id_profesor;
    document.getElementById('profNombre').value      = d.nombre;
    document.getElementById('profApellido').value    = d.apellido;
    document.getElementById('profEmail').value       = d.email;
    document.getElementById('profUsername').value    = d.username || '';
    document.getElementById('profAsignatura').value  = d.asignatura || '';
    document.getElementById('profTelefono').value    = d.telefono || '';
    document.getElementById('profStatus').checked    = d.STATUS == 1;
  }
  if (entity === 'matricula') {
    document.getElementById('matId').value         = d.id_matricula;
    document.getElementById('matEstudiante').value = d.estudiante_id;
    document.getElementById('matCurso').value      = d.curso_id;
    document.getElementById('matFecha').value      = d.fecha;
    document.getElementById('matStatus').checked   = d.STATUS == 1;
  }
  if (entity === 'calificacion') {
    document.getElementById('calId').value        = d.id_calificacion;
    document.getElementById('calMatricula').value = d.matricula_id;
    document.getElementById('calNota1').value     = d.nota_1 || '';
    document.getElementById('calNota2').value     = d.nota_2 || '';
    document.getElementById('calNota3').value     = d.nota_3 || '';
    document.getElementById('calNotaFinal').value = d.nota_final || '';
    document.getElementById('calObs').value       = d.observaciones || '';
  }

  modals[entity].show();
}

// -------------------------------------------------------
// BIND DE FORMULARIOS: submit → fetch al controller
// -------------------------------------------------------
function bindForm(formId, controller, idField, modalId, titleId) {
  const form = document.getElementById(formId);
  form.onsubmit = async (e) => {
    e.preventDefault();
    const formData = new FormData(form);

    // Si el switch no está marcado, enviar 0
    const switchNames = { formEstudiante:'status', formProfesor:'status', formMatricula:'STATUS' };
    const swName = switchNames[formId];
    if (swName && !formData.has(swName)) formData.append(swName, '0');

    try {
      const resp = await fetch(`controllers/${controller}.php?action=save`, {
        method: 'POST',
        body: formData
      });
      const res = await resp.json();

      if (res.status === 'success') {
        Swal.fire('¡Guardado!', 'El registro fue guardado correctamente.', 'success')
          .then(() => location.reload());
      } else {
        Swal.fire('Error', res.message || 'No se pudo guardar.', 'error');
      }
    } catch (err) {
      Swal.fire('Error', 'No se pudo conectar con el servidor.', 'error');
    }
  };
}

// -------------------------------------------------------
// TOGGLE STATUS: activa/desactiva un registro
// -------------------------------------------------------
async function toggleStatus(entity, id) {
  const controllers = {
    estudiante: 'EstudianteController',
    profesor:   'ProfesorController',
    matricula:  'MatriculaController'
  };
  const idParams = {
    estudiante: 'id_estudiante',
    profesor:   'id_profesor',
    matricula:  'id_matricula'
  };

  const result = await Swal.fire({
    title: '¿Cambiar estado?',
    text: 'Se activará o desactivará este registro.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Sí, cambiar',
    cancelButtonText: 'Cancelar'
  });

  if (result.isConfirmed) {
    const resp = await fetch(`controllers/${controllers[entity]}.php?action=toggleStatus&${idParams[entity]}=${id}`);
    const res  = await resp.json();
    if (res.status === 'success') {
      Swal.fire('Listo', 'Estado actualizado.', 'success').then(() => location.reload());
    } else {
      Swal.fire('Error', 'No se pudo cambiar el estado.', 'error');
    }
  }
}

// -------------------------------------------------------
// DELETE: eliminar calificación (única que se borra físicamente)
// -------------------------------------------------------
async function deleteRecord(entity, id) {
  const result = await Swal.fire({
    title: '¿Eliminar calificación?',
    text: 'Esta acción no se puede deshacer.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    confirmButtonText: 'Eliminar',
    cancelButtonText: 'Cancelar'
  });

  if (result.isConfirmed) {
    const resp = await fetch(`controllers/CalificacionController.php?action=delete&id_calificacion=${id}`);
    const res  = await resp.json();
    if (res.status === 'success') {
      Swal.fire('Eliminado', 'La calificación fue eliminada.', 'success').then(() => location.reload());
    } else {
      Swal.fire('Error', 'No se pudo eliminar.', 'error');
    }
  }
}

</script>
</body>
</html>