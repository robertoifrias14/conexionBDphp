<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';
require_once __DIR__ . '/includes/header.php';

$db = (new Database())->getConnection();
$totalTiendas = count((new Tienda($db))->getAll());
$totalTitulos = count((new Titulo($db))->getAll());
?>

<h2 class="mb-4">Dashboard — BookManager</h2>
<div class="row g-3">
  <div class="col-md-6">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h6 class="text-muted">Tiendas registradas</h6>
        <h3 class="fw-bold"><?= $totalTiendas ?></h3>
        <a href="views/tiendas/index.php" class="btn btn-primary btn-sm mt-2">Gestionar Tiendas</a>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h6 class="text-muted">Títulos en catálogo</h6>
        <h3 class="fw-bold"><?= $totalTitulos ?></h3>
        <a href="views/titulos/index.php" class="btn btn-success btn-sm mt-2">Gestionar Títulos</a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>