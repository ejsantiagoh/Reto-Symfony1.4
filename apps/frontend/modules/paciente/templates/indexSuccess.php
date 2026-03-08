<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><i class="bi bi-people text-success"></i> Pacientes</h2>
  <a href="<?php echo url_for('paciente/new') ?>" class="btn btn-success">
    <i class="bi bi-plus-lg"></i> Nuevo Paciente
  </a>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>#</th><th>Nombre</th><th>Apellido</th><th>F. Nacimiento</th>
          <th>Teléfono</th><th>Email</th><th>Dirección</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pacientes as $paciente): ?>
        <tr>
          <td><?php echo $paciente->getId() ?></td>
          <td><?php echo $paciente->getNombre() ?></td>
          <td><?php echo $paciente->getApellido() ?></td>
          <td><?php echo $paciente->getFechaNacimiento() ?></td>
          <td><?php echo $paciente->getTelefono() ?></td>
          <td><?php echo $paciente->getEmail() ?></td>
          <td><?php echo $paciente->getDireccion() ?></td>
          <td>
            <a href="<?php echo url_for('paciente/edit?id='.$paciente->getId()) ?>"
               class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
            <a href="<?php echo url_for('paciente/delete?id='.$paciente->getId()) ?>"
               class="btn btn-sm btn-outline-danger"
               onclick="return confirm('¿Eliminar?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!count($pacientes)): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">No hay pacientes registrados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($pager->haveToPaginate()): ?>
<nav class="mt-3">
  <ul class="pagination justify-content-center">
    <li class="page-item <?php echo $pager->getPage()==1?'disabled':'' ?>">
      <a class="page-link" href="<?php echo url_for('paciente/index?page=1') ?>">«</a></li>
    <li class="page-item <?php echo $pager->getPage()==1?'disabled':'' ?>">
      <a class="page-link" href="<?php echo url_for('paciente/index?page='.$pager->getPreviousPage()) ?>">‹</a></li>
    <?php foreach ($pager->getLinks() as $page): ?>
    <li class="page-item <?php echo $page==$pager->getPage()?'active':'' ?>">
      <a class="page-link" href="<?php echo url_for('paciente/index?page='.$page) ?>"><?php echo $page ?></a></li>
    <?php endforeach; ?>
    <li class="page-item <?php echo $pager->getPage()==$pager->getLastPage()?'disabled':'' ?>">
      <a class="page-link" href="<?php echo url_for('paciente/index?page='.$pager->getNextPage()) ?>">›</a></li>
    <li class="page-item <?php echo $pager->getPage()==$pager->getLastPage()?'disabled':'' ?>">
      <a class="page-link" href="<?php echo url_for('paciente/index?page='.$pager->getLastPage()) ?>">»</a></li>
  </ul>
</nav>
<?php endif; ?>