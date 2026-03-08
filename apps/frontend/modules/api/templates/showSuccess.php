<?php if (!$show): ?>
<div class="alert alert-warning">
  <i class="bi bi-exclamation-triangle"></i> <?php echo $error ?>
</div>
<a href="<?php echo url_for('api/index') ?>" class="btn btn-outline-secondary mt-2">
  <i class="bi bi-arrow-left"></i> Volver
</a>
<?php else: ?>

<div class="mb-3">
  <a href="<?php echo url_for('api/index') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Volver
  </a>
</div>

<div class="card" style="max-width:750px">
  <div class="row g-0">
    <div class="col-md-4">
      <?php if (!empty($show['image']['original'])): ?>
        <img src="<?php echo $show['image']['original'] ?>"
             class="img-fluid rounded-start" alt="<?php echo $show['name'] ?>"
             style="max-height:400px;object-fit:cover;width:100%">
      <?php endif; ?>
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h3><?php echo htmlspecialchars($show['name']) ?></h3>
        <?php if (!empty($show['genres'])): ?>
          <?php foreach ($show['genres'] as $g): ?>
            <span class="badge bg-info text-dark me-1"><?php echo $g ?></span>
          <?php endforeach; ?>
        <?php endif; ?>
        <table class="table table-sm mt-3">
          <tr><th>Estado</th><td><?php echo $show['status'] ?></td></tr>
          <tr><th>Idioma</th><td><?php echo $show['language'] ?></td></tr>
          <tr><th>Rating</th><td>
            <i class="bi bi-star-fill text-warning"></i>
            <?php echo !empty($show['rating']['average']) ? $show['rating']['average'] : 'N/A' ?>
          </td></tr>
          <tr><th>Red</th><td><?php echo !empty($show['network']['name']) ? $show['network']['name'] : 'N/A' ?></td></tr>
          <tr><th>Premiered</th><td><?php echo !empty($show['premiered']) ? $show['premiered'] : 'N/A' ?></td></tr>
        </table>
        <?php if (!empty($show['summary'])): ?>
          <p class="small text-muted"><?php echo strip_tags($show['summary']) ?></p>
        <?php endif; ?>
        <?php if ($cast): ?>
          <h6>Reparto principal:</h6>
          <ul class="list-unstyled">
            <?php foreach ($cast as $member): ?>
            <li>
              <i class="bi bi-person"></i>
              <strong><?php echo htmlspecialchars($member['person']['name']) ?></strong>
              <?php if (!empty($member['character']['name'])): ?>
                como <em><?php echo htmlspecialchars($member['character']['name']) ?></em>
              <?php endif; ?>
            </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php endif; ?>

