<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/header.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Tiendas</h2>
  <a href="crear.php" class="btn btn-primary">+ Nueva Tienda</a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Dirección</th>
          <th>Ciudad</th>
          <th>Estado</th>
          <th>País</th>
          <th>C.P.</th>
          <th>Términos</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tiendas as $t): ?>
          <tr>
            <td><?= htmlspecialchars($t['id_tienda']) ?></td>
            <td><?= htmlspecialchars($t['nombre_tienda']) ?></td>
            <td><?= htmlspecialchars($t['direcc_tienda'] ?? '') ?></td>
            <td><?= htmlspecialchars($t['ciudad'] ?? '') ?></td>
            <td><?= htmlspecialchars($t['estado'] ?? '') ?></td>
            <td><?= htmlspecialchars($t['pais'] ?? '') ?></td>
            <td><?= htmlspecialchars($t['cod_postal'] ?? '') ?></td>
            <td><?= htmlspecialchars($t['terminos'] ?? '') ?></td>
            <td>
              <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-warning">Editar</a>
              <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-danger">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>