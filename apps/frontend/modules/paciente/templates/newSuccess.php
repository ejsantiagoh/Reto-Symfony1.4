<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><i class="bi bi-person-plus text-success"></i> Nuevo Paciente</h2>
  <a href="<?php echo url_for('paciente/index') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Volver
  </a>
</div>
<div class="card" style="max-width:700px">
  <div class="card-body">
    <form action="<?php echo url_for('paciente/create') ?>" method="POST">
      <?php echo $form['_csrf_token']->render() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Nombre *</label>
          <?php echo $form['nombre']->render(['class'=>'form-control']) ?>
          <?php if($form['nombre']->hasError()): ?><div class="text-danger small"><?php echo $form['nombre']->getError() ?></div><?php endif; ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Apellido *</label>
          <?php echo $form['apellido']->render(['class'=>'form-control']) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Fecha de Nacimiento</label>
          <?php echo $form['fecha_nacimiento']->render(['class'=>'form-control','type'=>'date']) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Teléfono</label>
          <?php echo $form['telefono']->render(['class'=>'form-control']) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Email</label>
          <?php echo $form['email']->render(['class'=>'form-control']) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Dirección</label>
          <?php echo $form['direccion']->render(['class'=>'form-control']) ?>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
          <a href="<?php echo url_for('paciente/index') ?>" class="btn btn-outline-secondary ms-2">Cancelar</a>
        </div>
      </div>
    </form>
  </div>
</div>