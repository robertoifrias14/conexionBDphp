<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$id = $_GET['id'] ?? $_POST['id_tienda'] ?? '';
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
        $tiendaModel->delete($id);
        header('Location: index.php');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-3">Eliminar Tienda</h2>
<?php if ($error !== ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm p-4" style="max-width: 500px;">
  <p>¿Seguro que deseas eliminar la tienda <strong><?= htmlspecialchars($tienda['nombre_tienda']) ?></strong> (<?= htmlspecialchars($tienda['id_tienda']) ?>)?</p>
  <form method="POST" class="d-flex gap-2">
    <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($tienda['id_tienda']) ?>">
    <button type="submit" class="btn btn-danger">Sí, eliminar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>