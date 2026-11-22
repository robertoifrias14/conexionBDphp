<?php
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '');
$inSubdir = str_contains($scriptPath, '/views/');
$baseUrl = $inSubdir ? '../..' : '.';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookManager — Gestión de Librería</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
  <aside class="bg-dark text-white p-3 flex-shrink-0" style="width: 240px;">
    <h4 class="fw-bold mb-4">BookManager</h4>
    <ul class="nav flex-column gap-2">
      <li class="nav-item">
        <a class="nav-link text-white" href="<?= htmlspecialchars($baseUrl) ?>/index.php">Inicio</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-white" href="<?= htmlspecialchars($baseUrl) ?>/views/tiendas/index.php">Tiendas</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-white" href="<?= htmlspecialchars($baseUrl) ?>/views/titulos/index.php">Títulos</a>
      </li>
    </ul>
  </aside>
  <main class="flex-grow-1 p-4">