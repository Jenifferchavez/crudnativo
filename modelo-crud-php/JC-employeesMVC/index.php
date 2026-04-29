<?php
/**index.php: Panel de control principal con lógica de guardado activa.
 */

session_start();

//SEGURIDAD: verificamos si el usuario pasó por el login

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

require_once 'config/Database.php';
require_once 'models/Employee.php';

//INICIAMOS LA BASE DE DATOS
$db = (new Database()) -> getConnection();
$employee = new Employee($db);
$stmt = $employee -> read();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Employees Control</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" integrity="sha512-t4GWSVZO1eC8BM339Xd7Uphw5s17a86tIZIj8qRxhnKub6WoyhnrxeCIMeAqBPgdZGlCcG2PrZjMc+Wr78+5Xg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-width: 250px; height: 100vh; background: #212529; color: white; position: sticky; top: 0; }
        .nav-link { color: #adb5bd; padding: 15px; transition: 0.3s; }
        .nav-link:hover { color: white; background: #343a40; }
        .nav-link.active { color: white; background: #0d6efd; }
    </style>
</head>
<body class="d-flex">

<div class="sidebar shadow">
  <div class="p-4 text-center border-bottom border-secondary">
    <h5 class="fw-bold m-0 text-primary">RRHH SYSTEM</h5>
  </div>
  <nav class="nav flex-column mt-3">
    <a class="nav-link active" href="#"><i class="fas fa-users me-2"></i>Employees</a>
    
    <a href="controllers/AuthController.php?action=logout" class="nav-link text-danger mt-5">
      <i class="fas fa-sign-out-alt me-2"></i>Logout</a>
  </nav>
</div> 

<div class="container fluid p-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Welcome!, <span class="text-primary"><?= htmlspecialchars($_SESSION['user_name']) ?></span></h4>

    <button class="btn btn-primary shadow-sm" onclick="openModal()">
      <i class="fas fa-plus me-2"></i> Add New Employee
    </button>
  </div>

  <div class="card shadow-sm border-0">
    <div class="card-body p-0">
      <table class="table table-hover m-0" id="employeeTable">
        <thead class="table-light">
          <tr>
            <th class="ps-4">ID</th>
            <th>Full Name</th>
            <th>Position</th>
            <th>Email</th>
            <th>Hiring Date</th>
            <th>Status</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $stmt -> fetch(PDO::FETCH_ASSOC)):?>
            <tr>
               <td class="ps-4 fw-medium"><?= $row['idEmployee'] ?></td>
               <td class="ps-4 fw-medium"><?= $row['full_name'] ?></td>
               <td class="ps-4 fw-medium"><?= $row['position'] ?></td>
               <td class="ps-4 fw-medium"><?= $row['email'] ?></td>
               <td class="ps-4 fw-medium"><?= $row['hiring_date'] ?></td>
               <td class="ps-4 fw-medium">
                <span class="badge rounded-pill <?= $row['status'] ? 'bg-success' : 'bg-secondary'?>"><?= $row['status'] ? 'Active' : 'Disabled'?>
                </span>
               </td>
               <td class="text-center">
                <button onclick="openModal(<?=$row['idEmployee'] ?>)" class="btn btn-sm btn-info text-dark shadow-sm"><i class="fas fa-edit"></i></button>

                <button onclick="deleteEmp(<?=$row['idEmployee'] ?>)" class="btn btn-sm btn-danger text-dark shadow-sm"><i class="fas fa-trash"></i></button>
               </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

 <div class="modal fade" id="empModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="empForm">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">New Employee</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="idEmployee" id="empId">

          <div class="mb-3">
            <label for="" class="form-label small fw-bold">Full Name</label>
            <input type="text" name="full_name" id="empName" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Email Address</label>
            <input type="email" name="email" id="empEmail" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="" class="form-label small fw-bold">Position</label>
            <input type="text" name="position" id="empPosition" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Hiring Date</label>
            <input type="date" name="hiring_date" id="empHire" class="form-control" required>
          </div>
          <div class="mb-3 form-check form-switch">
            <input type="checkbox" class="form-check-input" name="status" id="empStatus" value="1" checked>
            <label class="form-check-label">Active Employee</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.min.js" integrity="sha512-3dZ9wIrMMij8rOH7X3kLfXAzwtcHpuYpEgQg1OA4QAob1e81H8ntUQmQm3pBudqIoySO5j0tHN4ENzA6+n2r4w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  //DEFINIMOS VARIABLES UNIVERSALES
  let myModal;
  let empForm;

  //ESPERAR A QUE EL NAVEGADOR CARGUE TODO EL HTML
  document.addEventListener('DOMContentLoaded', function() {
    //Inicializar el modal usando 'bootstrap' en minúsculas
    const modalElement = document.getElementById('empModal');
    myModal = new bootstrap.Modal(modalElement);

    //inicializar la referencia del formulario
    empForm = document.getElementById('empForm');

    //AGREGAR LA REFERENCIA AL FORMULARIO
    if(empForm) {
      empForm.onsubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData(empForm);

        //si el swith no está marcado, enviamos un 0
        if(!formData.has('status')) formData.append ('status', '0');

        try {
          const resp = await fetch('controllers/EmployeeController.php?action=save', {
            method:'POST',
            body:formData
          });

          const res = await resp.json();
          if(res.status === 'success') {
            Swal.fire('Success!', 'Employee added successfully', 'success').then(() => location.reload());
          } else {
            Swal.fire('Error', res.message, 'error');
          }
        } catch (err) {
          Swal.fire('Info', 'You have not configured the EmployeeController.php Controller yet', 'info');
        }
      }
    }
  });

  //esta es una función netamente educativa y ejemplificativa para el modal
  function openModal(id = null) {
    //verificar que el formulario ya esté cargado
    if (empForm) {
      empForm.reset();
      document.getElementById('empId').value = id || '';
      document.getElementById('modalTitle').innerText = id ? 'Edit Employee':'New Employee';

      if (id) {
        const row = document.querySelector(`button[onclick="openModal(${id})"]`).closest('tr');
        document.getElementById('empName').value = row.cells[1].innerText;
        document.getElementById('empPosition').value = row.cells[2].innerText;
        document.getElementById('empEmail').value = row.cells[3].innerText;
        document.getElementById('empHire').value = row.cells[4].innerText;
      }

      //MOSTRAR LA VENTANA
      myModal.show();

    }
  }

  function deleteEmp(id) {
     Swal.fire({
      title: 'Delete employee?',
      text: "This action will delete the employee from the database.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      confirmButtonText: 'Delete'
     }).then(async (result) => {
      if (result.isConfirmed) {
        const response = await fetch(`controllers/EmployeeController.php?action=delete&idEmployee=${id}`);
        const res = await response.json();

        if (res.status === 'success') {
          Swal.fire('Deleted!', 'The record has been deleted.', 'success').then(() => location.reload());
        }
      }
     });
  }
          
</script>
</body>
</html>