<div class="d-flex justify-content-between align-items-center mb-3">
  <h2><i class="bi bi-tv text-success"></i> Series de TV — TVMaze API</h2>
</div>

<!-- Buscador -->
<form method="GET" action="<?php echo url_for('api/index') ?>" class="row g-2 mb-4">
  <div class="col-md-4">
    <input type="text" name="query" class="form-control"
           placeholder="Buscar serie..." value="<?php echo htmlspecialchars($query) ?>">
  </div>
  <div class="col-auto">
    <button type="submit" class="btn btn-success"><i class="bi bi-search"></i> Buscar</button>
    <a href="<?php echo url_for('api/index') ?>" class="btn btn-outline-secondary">Ver todas</a>
  </div>
</form>

<?php if ($error): ?>
  <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?php echo $error ?></div>
<?php endif; ?>

<!-- Cards -->
<div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
  <?php foreach ($shows as $show): ?>
  <div class="col">
    <div class="card h-100 shadow-sm">
      <?php if (!empty($show['image']['medium'])): ?>
        <img src="<?php echo $show['image']['medium'] ?>" class="card-img-top"
             alt="<?php echo htmlspecialchars($show['name']) ?>"
             style="height:200px;object-fit:cover">
      <?php else: ?>
        <div class="bg-secondary d-flex align-items-center justify-content-center"
             style="height:200px">
          <i class="bi bi-tv text-white" style="font-size:3rem"></i>
        </div>
      <?php endif; ?>
      <div class="card-body p-2">
        <h6 class="card-title mb-1"><?php echo htmlspecialchars($show['name']) ?></h6>
        <?php if (!empty($show['genres'])): ?>
          <span class="badge bg-info text-dark"><?php echo $show['genres'][0] ?></span>
        <?php endif; ?>
        <p class="small text-muted mt-1 mb-0">
          <i class="bi bi-star-fill text-warning"></i>
          <?php echo !empty($show['rating']['average']) ? $show['rating']['average'] : 'N/A' ?>
          &nbsp;|&nbsp;
          <?php echo !empty($show['status']) ? $show['status'] : '' ?>
        </p>
      </div>
      <div class="card-footer p-2">
        <a href="<?php echo url_for('@api_show?id='.$show['id']) ?>"
           class="btn btn-sm btn-outline-success w-100">Ver detalle</a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>

  <?php if (empty($shows) && !$error): ?>
  <div class="col-12">
    <p class="text-muted text-center py-4">No se encontraron resultados.</p>
  </div>
  <?php endif; ?>
</div>

<!-- Paginación (solo en modo listado, no búsqueda) -->
<?php if (!$isSearch): ?>
<nav>
  <ul class="pagination justify-content-center">
    <li class="page-item <?php echo $page <= 0 ? 'disabled' : '' ?>">
      <a class="page-link" href="<?php echo url_for('api/index') ?>?page=0">«</a>
    </li>
    <li class="page-item <?php echo $page <= 0 ? 'disabled' : '' ?>">
      <a class="page-link" href="<?php echo url_for('api/index') ?>?page=<?php echo max(0, $page-1) ?>">‹</a>
    </li>
    <li class="page-item active">
      <span class="page-link">Página <?php echo $page + 1 ?></span>
    </li>
    <li class="page-item">
      <a class="page-link" href="<?php echo url_for('api/index') ?>?page=<?php echo $page+1 ?>">›</a>
    </li>
  </ul>
</nav>
<?php endif; ?>