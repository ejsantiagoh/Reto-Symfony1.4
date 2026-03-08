<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SoftwareMédico</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar-brand { font-weight: 700; letter-spacing: 1px; }
    .sidebar { min-height: calc(100vh - 56px); background: #fff; border-right: 1px solid #dee2e6; }
    .sidebar .nav-link { color: #495057; border-radius: 8px; margin-bottom: 4px; }
    .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #e9ecef; color: #0d6efd; }
    .sidebar .nav-link i { margin-right: 8px; }
    .main-content { padding: 2rem; }
    .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
    .table th { background: #f1f3f5; font-size: .85rem; text-transform: uppercase; letter-spacing: .5px; }
    .pagination .page-link { color: #0d6efd; }
    .pagination .page-item.active .page-link { background: #0d6efd; border-color: #0d6efd; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?php echo url_for('@homepage') ?>">
      <i class="bi bi-heart-pulse-fill"></i> SoftwareMédico
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="<?php echo url_for('medico/index') ?>">
            <i class="bi bi-person-badge"></i> Médicos
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo url_for('paciente/index') ?>">
            <i class="bi bi-people"></i> Pacientes
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo url_for('cita/index') ?>">
            <i class="bi bi-calendar-check"></i> Citas
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo url_for('@api_view') ?>">
            <i class="bi bi-tv"></i> Series de TV — TVMaze API
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Contenido -->
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar pt-3 d-none d-md-block">
      <nav class="nav flex-column">
        <a class="nav-link" href="<?php echo url_for('medico/index') ?>">
          <i class="bi bi-person-badge"></i> Médicos
        </a>
        <a class="nav-link" href="<?php echo url_for('paciente/index') ?>">
          <i class="bi bi-people"></i> Pacientes
        </a>
        <a class="nav-link" href="<?php echo url_for('cita/index') ?>">
          <i class="bi bi-calendar-check"></i> Citas
        </a>
        <hr>
        <a class="nav-link" href="<?php echo url_for('@api_view') ?>">
          <i class="bi bi-tv"></i> Series de TV — TVMaze API
        </a>
      </nav>
    </div>
    <!-- Main -->
    <div class="col-md-10 main-content">
      <?php echo $sf_content ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
