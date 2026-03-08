<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><i class="bi bi-calendar-check text-danger"></i> Citas</h2>
  <a href="<?php echo url_for('cita/new') ?>" class="btn btn-danger">
    <i class="bi bi-plus-lg"></i> Nueva Cita
  </a>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>#</th><th>Fecha</th><th>Hora</th><th>Médico</th>
          <th>Paciente</th><th>Motivo</th><th>Estado</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($citas as $cita): ?>
        <?php
          $estado = $cita->getEstado();
          $badge = $estado == 'Completada' ? 'success' : ($estado == 'Cancelada' ? 'danger' : 'warning');
        ?>
        <tr>
          <td><?php echo $cita->getId() ?></td>
          <td><?php echo $cita->getFecha() ?></td>
          <td><?php echo $cita->getHora() ?></td>
          <td><?php echo $cita->getMedico()->getNombre().' '.$cita->getMedico()->getApellido() ?></td>
          <td><?php echo $cita->getPaciente()->getNombre().' '.$cita->getPaciente()->getApellido() ?></td>
          <td><?php echo substr($cita->getMotivo(), 0, 40) ?>...</td>
          <td><span class="badge bg-<?php echo $badge ?>"><?php echo $estado ?></span></td>
          <td>
            <a href="<?php echo url_for('cita/edit?id='.$cita->getId()) ?>"
               class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
            <a href="<?php echo url_for('cita/delete?id='.$cita->getId()) ?>"
               class="btn btn-sm btn-outline-danger"
               onclick="return confirm('¿Eliminar cita?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!count($citas)): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">No hay citas registradas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($pager->haveToPaginate()): ?>
<nav class="mt-3">
  <ul class="pagination justify-content-center">
    <li class="page-item <?php echo $pager->getPage()==1?'disabled':'' ?>">
      <a class="page-link" href="<?php echo url_for('cita/index?page=1') ?>">«</a></li>
    <li class="page-item <?php echo $pager->getPage()==1?'disabled':'' ?>">
      <a class="page-link" href="<?php echo url_for('cita/index?page='.$pager->getPreviousPage()) ?>">‹</a></li>
    <?php foreach ($pager->getLinks() as $page): ?>
    <li class="page-item <?php echo $page==$pager->getPage()?'active':'' ?>">
      <a class="page-link" href="<?php echo url_for('cita/index?page='.$page) ?>"><?php echo $page ?></a></li>
    <?php endforeach; ?>
    <li class="page-item <?php echo $pager->getPage()==$pager->getLastPage()?'disabled':'' ?>">
      <a class="page-link" href="<?php echo url_for('cita/index?page='.$pager->getNextPage()) ?>">›</a></li>
    <li class="page-item <?php echo $pager->getPage()==$pager->getLastPage()?'disabled':'' ?>">
      <a class="page-link" href="<?php echo url_for('cita/index?page='.$pager->getLastPage()) ?>">»</a></li>
  </ul>
</nav>
<?php endif; ?>