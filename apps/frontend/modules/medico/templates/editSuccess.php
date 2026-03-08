<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><i class="bi bi-pencil-square text-warning"></i> Editar Médico</h2>
  <a href="<?php echo url_for('medico/index') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Volver
  </a>
</div>

<div class="card" style="max-width:700px">
  <div class="card-body">
    <form action="<?php echo url_for('medico/update?id='.$form->getObject()->getId()) ?>" method="POST">
      <?php echo $form['_csrf_token']->render() ?>
      <input type="hidden" name="sf_method" value="PUT">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Nombre *</label>
          <?php echo $form['nombre']->render(['class' => 'form-control']) ?>
          <?php if ($form['nombre']->hasError()): ?>
            <div class="text-danger small"><?php echo $form['nombre']->getError() ?></div>
          <?php endif; ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Apellido *</label>
          <?php echo $form['apellido']->render(['class' => 'form-control']) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Especialidad</label>
          <?php echo $form['especialidad']->render(['class' => 'form-control']) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Teléfono</label>
          <?php echo $form['telefono']->render(['class' => 'form-control']) ?>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Email</label>
          <?php echo $form['email']->render(['class' => 'form-control']) ?>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-warning">
            <i class="bi bi-save"></i> Actualizar
          </button>
          <a href="<?php echo url_for('medico/delete?id='.$form->getObject()->getId()) ?>"
             class="btn btn-danger ms-2"
             onclick="return confirm('¿Eliminar?')">
            <i class="bi bi-trash"></i> Eliminar
          </a>
        </div>
      </div>
    </form>
  </div>
</div>