<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><i class="bi bi-person-badge text-primary"></i> Médicos</h2>
  <a href="<?php echo url_for('medico/new') ?>" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> Nuevo Médico
  </a>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>#</th><th>Nombre</th><th>Apellido</th>
          <th>Especialidad</th><th>Teléfono</th><th>Email</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($medicos as $medico): ?>
        <tr>
          <td><?php echo $medico->getId() ?></td>
          <td><?php echo $medico->getNombre() ?></td>
          <td><?php echo $medico->getApellido() ?></td>
          <td><span class="badge bg-info text-dark"><?php echo $medico->getEspecialidad() ?></span></td>
          <td><?php echo $medico->getTelefono() ?></td>
          <td><?php echo $medico->getEmail() ?></td>
          <td>
            <a href="<?php echo url_for('medico/edit?id='.$medico->getId()) ?>"
               class="btn btn-sm btn-outline-warning">
              <i class="bi bi-pencil"></i>
            </a>
            <a href="<?php echo url_for('medico/delete?id='.$medico->getId()) ?>"
               class="btn btn-sm btn-outline-danger"
               onclick="return confirm('¿Eliminar este médico?')">
              <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!count($medicos)): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No hay médicos registrados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Paginación Bootstrap -->
<?php if ($pager->haveToPaginate()): ?>
<nav class="mt-3">
  <ul class="pagination justify-content-center">
    <li class="page-item <?php echo $pager->getPage() == 1 ? 'disabled' : '' ?>">
      <a class="page-link" href="<?php echo url_for('medico/index?page=1') ?>">«</a>
    </li>
    <li class="page-item <?php echo $pager->getPage() == 1 ? 'disabled' : '' ?>">
      <a class="page-link" href="<?php echo url_for('medico/index?page='.$pager->getPreviousPage()) ?>">‹</a>
    </li>
    <?php foreach ($pager->getLinks() as $page): ?>
    <li class="page-item <?php echo $page == $pager->getPage() ? 'active' : '' ?>">
      <a class="page-link" href="<?php echo url_for('medico/index?page='.$page) ?>"><?php echo $page ?></a>
    </li>
    <?php endforeach; ?>
    <li class="page-item <?php echo $pager->getPage() == $pager->getLastPage() ? 'disabled' : '' ?>">
      <a class="page-link" href="<?php echo url_for('medico/index?page='.$pager->getNextPage()) ?>">›</a>
    </li>
    <li class="page-item <?php echo $pager->getPage() == $pager->getLastPage() ? 'disabled' : '' ?>">
      <a class="page-link" href="<?php echo url_for('medico/index?page='.$pager->getLastPage()) ?>">»</a>
    </li>
  </ul>
</nav>
<p class="text-center text-muted small">
  Página <?php echo $pager->getPage() ?> de <?php echo $pager->getLastPage() ?>
  (<?php echo $pager->getNbResults() ?> registros)
</p>
<?php endif; ?>