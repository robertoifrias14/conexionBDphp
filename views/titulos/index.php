<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../includes/header.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Títulos</h2>
  <a href="crear.php" class="btn btn-success">+ Nuevo Título</a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Título</th>
          <th>Tipo</th>
          <th>Editorial</th>
          <th>Precio</th>
          <th>Contrato</th>
          <th>Notas</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($titulos as $lib): ?>
          <tr>
            <td><?= htmlspecialchars($lib['id_titulo']) ?></td>
            <td><?= htmlspecialchars($lib['titulo']) ?></td>
            <td><?= htmlspecialchars($lib['tipo'] ?? '') ?></td>
            <td><?= htmlspecialchars($lib['nombre_pub'] ?? $lib['id_pub'] ?? '—') ?></td>
            <td><?= $lib['precio'] !== null ? '$' . number_format((float) $lib['precio'], 2) : '—' ?></td>
            <td><?= (($lib['contrato'] ?? '0') === '1') ? 'Sí' : 'No' ?></td>
            <td><?= htmlspecialchars($lib['notas'] ?? '') ?></td>
            <td>
              <a href="editar.php?id=<?= urlencode($lib['id_titulo']) ?>" class="btn btn-sm btn-warning">Editar</a>
              <a href="eliminar.php?id=<?= urlencode($lib['id_titulo']) ?>" class="btn btn-sm btn-danger">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>