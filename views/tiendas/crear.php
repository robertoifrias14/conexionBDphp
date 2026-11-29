<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = (new Database())->getConnection();
        $tiendaModel = new Tienda($db);
        $tiendaModel->create($_POST);
        header('Location: index.php');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-3">Crear Tienda</h2>
<?php if ($error !== ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="card border-0 shadow-sm p-4" style="max-width: 650px;">
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">ID Tienda *</label>
      <input type="text" name="id_tienda" maxlength="4" class="form-control" required value="<?= htmlspecialchars($_POST['id_tienda'] ?? '') ?>">
    </div>
    <div class="col-md-8 mb-3">
      <label class="form-label">Nombre de la Tienda *</label>
      <input type="text" name="nombre_tienda" maxlength="40" class="form-control" required value="<?= htmlspecialchars($_POST['nombre_tienda'] ?? '') ?>">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Dirección *</label>
    <input type="text" name="direcc_tienda" maxlength="40" class="form-control" required value="<?= htmlspecialchars($_POST['direcc_tienda'] ?? '') ?>">
  </div>
  <div class="row">
    <div class="col-md-5 mb-3">
      <label class="form-label">Ciudad *</label>
      <input type="text" name="ciudad" maxlength="15" class="form-control" required value="<?= htmlspecialchars($_POST['ciudad'] ?? '') ?>">
    </div>
    <div class="col-md-3 mb-3">
      <label class="form-label">Estado *</label>
      <input type="text" name="estado" maxlength="2" class="form-control" required value="<?= htmlspecialchars($_POST['estado'] ?? '') ?>">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">País *</label>
      <input type="text" name="pais" maxlength="3" class="form-control" required value="<?= htmlspecialchars($_POST['pais'] ?? 'USA') ?>">
    </div>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">C.P. *</label>
      <input type="text" name="cod_postal" maxlength="5" class="form-control" required value="<?= htmlspecialchars($_POST['cod_postal'] ?? '') ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Términos *</label>
      <input type="text" name="terminos" maxlength="6" class="form-control" required value="<?= htmlspecialchars($_POST['terminos'] ?? 'Net 30') ?>">
    </div>
  </div>
  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </div>
</form>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>