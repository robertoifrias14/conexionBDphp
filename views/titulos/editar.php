<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: index.php');
    exit;
}

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$tituloData = $tituloModel->getById($id);
$publicadores = $tituloModel->getPublicadores();

if (!$tituloData) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->update($id, $_POST);
        header('Location: index.php');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $tituloData = array_merge($tituloData, $_POST);
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-3">Editar Título (<?= htmlspecialchars($tituloData['id_titulo']) ?>)</h2>
<?php if ($error !== ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="card border-0 shadow-sm p-4" style="max-width: 650px;">
  <div class="mb-3">
    <label class="form-label">Título *</label>
    <input type="text" name="titulo" maxlength="60" class="form-control" required value="<?= htmlspecialchars($tituloData['titulo']) ?>">
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Tipo *</label>
      <input type="text" name="tipo" maxlength="15" class="form-control" required value="<?= htmlspecialchars($tituloData['tipo'] ?? '') ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Editorial (id_pub) *</label>
      <select name="id_pub" class="form-select" required>
        <option value="">-- Seleccionar editorial --</option>
        <?php foreach ($publicadores as $pub): ?>
          <option value="<?= htmlspecialchars($pub['id_pub']) ?>" <?= (($tituloData['id_pub'] ?? '') === $pub['id_pub']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($pub['nombre_pub']) ?> (<?= htmlspecialchars($pub['id_pub']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Precio</label>
      <input type="number" step="0.01" min="0" name="precio" class="form-control" value="<?= htmlspecialchars($tituloData['precio'] !== null ? (string) $tituloData['precio'] : '') ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Contrato *</label>
      <select name="contrato" class="form-select" required>
        <option value="1" <?= ((string) ($tituloData['contrato'] ?? '1') === '1') ? 'selected' : '' ?>>Sí (1)</option>
        <option value="0" <?= ((string) ($tituloData['contrato'] ?? '1') === '0') ? 'selected' : '' ?>>No (0)</option>
      </select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Notas</label>
    <textarea name="notas" maxlength="255" class="form-control" rows="2"><?= htmlspecialchars($tituloData['notas'] ?? '') ?></textarea>
  </div>
  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-warning">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </div>
</form>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>