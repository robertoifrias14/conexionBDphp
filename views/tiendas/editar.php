<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: index.php');
    exit;
}

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tiendaModel->update($id, $_POST);
        header('Location: index.php');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $tienda = array_merge($tienda, $_POST);
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-3">Editar Tienda (<?= htmlspecialchars($tienda['id_tienda']) ?>)</h2>
<?php if ($error !== ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="card border-0 shadow-sm p-4" style="max-width: 600px;">
  <div class="mb-3">
    <label class="form-label">Nombre de la Tienda *</label>
    <input type="text" name="nombre_tienda" class="form-control" required value="<?= htmlspecialchars($tienda['nombre_tienda']) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Dirección</label>
    <input type="text" name="direccion" class="form-control" value="<?= htmlspecialchars($tienda['direccion'] ?? '') ?>">
  </div>
  <div class="row">
    <div class="col-md-5 mb-3">
      <label class="form-label">Ciudad</label>
      <input type="text" name="ciudad" class="form-control" value="<?= htmlspecialchars($tienda['ciudad'] ?? '') ?>">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Estado</label>
      <input type="text" name="estado" class="form-control" value="<?= htmlspecialchars($tienda['estado'] ?? '') ?>">
    </div>
    <div class="col-md-3 mb-3">
      <label class="form-label">C.P.</label>
      <input type="text" name="codigo_postal" class="form-control" value="<?= htmlspecialchars($tienda['codigo_postal'] ?? '') ?>">
    </div>
  </div>
  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-warning">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </div>
</form>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>