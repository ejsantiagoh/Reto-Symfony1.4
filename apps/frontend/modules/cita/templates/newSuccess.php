<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><i class="bi bi-calendar-plus text-danger"></i> Nueva Cita</h2>
  <a href="<?php echo url_for('cita/index') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Volver
  </a>
</div>
<div class="card" style="max-width:700px">
  <div class="card-body">
    <form action="<?php echo url_for('cita/create') ?>" method="POST">
      <?php echo $form['_csrf_token']->render() ?>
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
          <?php echo $form['fecha']->render(['class'=>'form-control','type'=>'date']) ?>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Hora *</label>
          <?php echo $form['hora']->render(['class'=>'form-control','type'=>'time']) ?>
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
          <button type="submit" class="btn btn-danger"><i class="bi bi-save"></i> Guardar</button>
          <a href="<?php echo url_for('cita/index') ?>" class="btn btn-outline-secondary ms-2">Cancelar</a>
        </div>
      </div>
    </form>
  </div>
</div>
