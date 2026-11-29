<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->create($_POST);
        header('Location: index.php');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-3">Crear Título</h2>
<?php if ($error !== ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="card border-0 shadow-sm p-4" style="max-width: 650px;">
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">ID Título *</label>
      <input type="text" name="id_titulo" maxlength="6" class="form-control" required value="<?= htmlspecialchars($_POST['id_titulo'] ?? '') ?>">
    </div>
    <div class="col-md-8 mb-3">
      <label class="form-label">Título *</label>
      <input type="text" name="titulo" maxlength="60" class="form-control" required value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>">
    </div>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Tipo *</label>
      <input type="text" name="tipo" maxlength="15" class="form-control" required value="<?= htmlspecialchars($_POST['tipo'] ?? '') ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Editorial (id_pub) *</label>
      <select name="id_pub" class="form-select" required>
        <option value="">-- Seleccionar editorial --</option>
        <?php foreach ($publicadores as $pub): ?>
          <option value="<?= htmlspecialchars($pub['id_pub']) ?>" <?= (($_POST['id_pub'] ?? '') === $pub['id_pub']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($pub['nombre_pub']) ?> (<?= htmlspecialchars($pub['id_pub']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Precio</label>
      <input type="number" step="0.01" min="0" name="precio" class="form-control" value="<?= htmlspecialchars($_POST['precio'] ?? '') ?>">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Fecha Publicación</label>
      <input type="datetime-local" name="fecha_pub" class="form-control" value="<?= htmlspecialchars($_POST['fecha_pub'] ?? '') ?>">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Contrato *</label>
      <select name="contrato" class="form-select" required>
        <option value="1" <?= (($_POST['contrato'] ?? '1') === '1') ? 'selected' : '' ?>>Sí (1)</option>
        <option value="0" <?= (($_POST['contrato'] ?? '1') === '0') ? 'selected' : '' ?>>No (0)</option>
      </select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Notas</label>
    <textarea name="notas" maxlength="255" class="form-control" rows="2"><?= htmlspecialchars($_POST['notas'] ?? '') ?></textarea>
  </div>
  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </div>
</form>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>