<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$id = $_GET['id'] ?? $_POST['id_titulo'] ?? '';
if ($id === '') {
    header('Location: index.php');
    exit;
}

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$tituloData = $tituloModel->getById($id);

if (!$tituloData) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->delete($id);
        header('Location: index.php');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-3">Eliminar Título</h2>
<?php if ($error !== ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm p-4" style="max-width: 500px;">
  <p>¿Seguro que deseas eliminar el título <strong><?= htmlspecialchars($tituloData['titulo']) ?></strong> (<?= htmlspecialchars($tituloData['id_titulo']) ?>)?</p>
  <form method="POST" class="d-flex gap-2">
    <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($tituloData['id_titulo']) ?>">
    <button type="submit" class="btn btn-danger">Sí, eliminar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>