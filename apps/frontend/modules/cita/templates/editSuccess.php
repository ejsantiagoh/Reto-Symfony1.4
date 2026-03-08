<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><i class="bi bi-pencil-square text-warning"></i> Editar Cita</h2>
  <a href="<?php echo url_for('cita/index') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Volver
  </a>
</div>
<div class="card" style="max-width:700px">
  <div class="card-body">
    <form action="<?php echo url_for('cita/update?id='.$form->getObject()->getId()) ?>" method="POST">
      <?php echo $form['_csrf_token']->render() ?>
      <input type="hidden" name="sf_method" value="PUT">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Médico *</label>
          <?php echo $form['medico_id']->render(['class'=>'form-select']) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Paciente *</label>
          <?php echo $form['paciente_id']->render(['class'=>'form-select']) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Fecha *</label>
          <?php echo $form['fecha']->render(['class'=>'form-control']) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Hora *</label>
          <?php echo $form['hora']->render(['class'=>'form-control']) ?>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Motivo</label>
          <?php echo $form['motivo']->render(['class'=>'form-control','rows'=>3]) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Estado</label>
          <?php echo $form['estado']->render(['class'=>'form-select']) ?>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Actualizar</button>
          <a href="<?php echo url_for('cita/delete?id='.$form->getObject()->getId()) ?>"
             class="btn btn-danger ms-2" onclick="return confirm('¿Eliminar cita?')">
            <i class="bi bi-trash"></i> Eliminar
          </a>
        </div>
      </div>
    </form>
  </div>
</div>
